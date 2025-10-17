<?php

namespace App\Http\Controllers;

use Auth;
use Uuid;
use Image;
use App\Pupil;
use App\Receipt;
use App\eChambers;
use App\Greenlist;
use App\SubProduct;
use App\FlightBooking;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function newAvatar($imageData, $userAvatar){

		$file_name = $userAvatar;

		if(!is_null($imageData)) {
			$the_image = base64_decode(preg_replace('#^data:image/\w+;base64.#i', '', $imageData));
			$img = Image::make($the_image)->encode('jpg', 100);
			$file_name = Uuid::generate()->string .'.jpg';
			$img->save(public_path('/uploads/avatars/'. $file_name), 100);
		}
		return $file_name;
	}

	public function inGreenList()
	{
		return Greenlist::where('bar_number', Auth::user()->bar_number)->exists();
	}

    public function makePayment($post_id, $amount, $params = '', $description = '') {
        $client = new Client();
        $base_url = 'https://api.paystack.co/transaction/initialize';
        $result = $client->post($base_url, [
            'headers' => [
                'Content-Type' => 'application/json',
                'Authorization' => "Bearer ". env('PAYSTACK_SECRET_KEY'),
                'Accept'        => 'application/json'
            ],
            'json' => [
                'email' => request()->user()->email,
                'amount' => (int) ceil($amount * 100),
                'currency' => 'GHS',
                'metadata' => [
                    'post_id' => $post_id,
                    'description' => $description . ' - ' . request()->user()->bar_number,
                    'type' => str_replace('&type=', '', $params),
                    // 'custom_fields' => [[
                    // ]]
                ],
            ]
        ])->getBody();

        $mydata = json_decode($result);

        $data = (array)((array)$mydata)['data'];
        $auth_url = $data['authorization_url'];

        \App\Paystack::create([
            'reference' => $data['reference'],
            'access_code' => $data['access_code'],
        ]);

        return $auth_url;
    }

    public function verifyPay($post, $type = '', $desc = null)
    {
        if (inString($post->url, 'paystack')) {
            $checkPStack = $this->checkPayStack(payRef($post->url));
            $payStatus = $checkPStack['status'];
            $type = $checkPStack['type'];
            $parsed_url = [
                "post_id" => $post->id,
                "type" => $type,
            ];

            if (env('APP_ENV') !== 'production') $payStatus = 'success';
            if ($payStatus != 'success') return redirect($post->url);
        } else {

        	parse_str(parse_url($post->url)['query'], $parsed_url);
            extract($parsed_url);

        	$client = new Client();
            $base_url = 'https://app.slydepay.com.gh/api/merchant/invoice/checkstatus';
            $result = $client->post($base_url, [
                'headers' => ['Content-Type' => 'application/json'],
                'json' => [
                    'emailOrMobileNumber' => env('SLYDE_USERNAME', '233244476437'),
                    'merchantKey' => env('SLYDE_API_KEY', '1538227096586'),
                    'payToken' => $pay_token,
                    'orderCode' => $cust_ref,
                    'confirmTransaction' => true
                ]
            ])->getBody();

            $payStatus = json_decode($result)->result; // NEW, PENDING, CONFIRMED, CANCELLED, DISPUTED

            if (env('APP_ENV') !== 'production') $payStatus = 'CONFIRMED';
            if (in_array($payStatus, ['NEW', 'PENDING', 'CANCELLED'])) return redirect($post->url);
            if ($payStatus == 'DISPUTED') return goHome('info', 'Payment Disputed. Contact the GBA');
        }
        if (in_array($payStatus, ['CONFIRMED', 'success'])) {

            if (in_array($type, ['order', 'orders'])) {
                $post->status = $post->method = 1;
                $post->date_paid = NOW();
                $post->save();
                return redirect()->action('OrderController@payback', $parsed_url);
            }

            $details = [
                [
                    "description"   => $post->transaction->description ?? 'GhBar Association Payment',
                    "amount"        => $post->amount,
                ],
            ];
            if ($post->add_amount) {
                $details[] = [
                    "description"   => $post->add_amount_details,
                    "amount"        => $post->add_amount,
                ];
            }
            // dd($desc);
            $trans_desc = $desc ?? ($type == 'conf_pay' ? $post->conference->title : $post->transaction->description);

            $receipt = $this->createReceipt($post->user, $trans_desc, $details);
            $post->receipt_id = $receipt->id; $post->save();

            if ($type == 'pupilage') {
                $post->paid = 1; $post->save();
                return redirect()->action('PupilageController@payback', $parsed_url);
            }
            else {
                $post->status = 1; $post->save();
            }

            if ($type == 'license') return redirect()->action('LicenseController@payback', $parsed_url);
            if ($type == 'echambers') return redirect()->action('EChambersController@payback', $parsed_url);
            if ($type == 'conf_pay') return redirect()->action('ConferenceController@payback', $parsed_url);

            if (in_array( $type, ['chambers', 'legal_dept'] )) return redirect()->action('ChambersController@payback', $parsed_url);
        	return goHome('success', 'Thank you. Payment has been successful');
        } else {
            return goHome('error', 'There is an issue with your application... Kindly contact the GBA');
        }
    }

    public function makeCert($post, $cert_name, $serial_number, $image_name, $year_suffix, $date = null)
    {
        $clen = strlen($cert_name);
        $path = public_path('img/'.$image_name.'.jpg');
        $image = imagecreatefromjpeg($path);
        $color = imagecolorallocate($image, 0, 0, 0);
        $string = $cert_name;
        $fontSize = $clen > 45 ? 17 : 20;
        $font = public_path('fonts/arial.ttf');
        $text_box = imagettfbbox($fontSize,0,$font,$string);
        $text_width = abs($text_box[4] - $text_box[0]) + 10;

        $x = (imagesx($image)/2) - ($text_width/2);
        $y = 635;
        imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $string);

        // day
        $x = 255; $y = 820;
        imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $date ? $date->format('d') : date('d'));

        // month
        $x = 555; $y = 820;
        imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $date ? $date->format('M') : date('M'));

        // year
        $x = 730; $y = 820;
        imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $date ? $date->format('y') : date('y'));

        // year
        if ($post->post_type == 'license') {
            $x = 675; $y = 706;
            imagettftext($image, 17, 0, $x, $y, $color, $font, $year_suffix);
        }

        // serial_number
        $x = 680; $y = 140; $fontSize = 18;

        $post->cert_number = $serial_number; $post->save(); //Insert serial# into db
        if ($post->post_type == 'chambers') {
            $ch = eChambers::find($post->post_id);
            if ($ch->currentCert()) $ch->update(['cert_number' => $ch->currentCert()]);
        }

        if ($post->post_type == 'pupilage') {
            $fontSize = 17;
            $serial_number = substr_replace($serial_number, 'Pu', 1, 0);
        }

        imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $serial_number);

        if ($post->post_type == 'pupilage') {
            $pup = Pupil::find($post->post_id);
            $fontSize = 12; $x = 770; $y = 695; // start_date
            imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $pup->start_date);
            $x = 60; $y = 720; // end_date
            imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $pup->end_date);
            $x = 230; $snr = getLawyer($pup->s_bar_number); // senior name
            imagettftext($image, $fontSize, 0, $x, $y, $color, $font, str_limit($snr->fullName(). " ($snr->bar_number)", 36, " ..."));
            $x = 570; $ch_name = $pup->chamber_name ?? ''; // chambers_name
            imagettftext($image, $fontSize, 0, $x, $y, $color, $font, str_limit($ch_name, 28, " ..."));
        }

        imagejpeg($image,  $fileName = public_path('certs/'.$post->id.'.jpg'), $quality = 80);

        return public_path('certs/'.$post->id.'.jpg');
    }

    public function createReceipt($user, $title, $details)
    {
        $receipt = Receipt::create([
            'title' => $title ?? 'Receipt',
            'user_id' => $user->id ?? 0,
            'name' => $user->fullName() ?? '',
            'email' => $user->email ?? '',
            'address' => $user->chamber_address ?? '',
            'phone' => $user->address ?? '',
            "details" => json_encode($details),
        ]);

        return $receipt;
    }

    public function chambersBack($order)
    {
        $post = eChambers::find($order->post_id);
        $post->status = 1;
        $exp_date = $post->exp_date ?? now(); // new date minus one day
        $exp_date->year = $order->product->year + 1;
        $post->exp_date = $exp_date;
        $post->save();
        return true;
    }

    public function hotelBack($order)
    {
        SubProduct::find($order->post_id)->decrement('qty',1);
        return true;
    }

    public function flightBack($order)
    {
        FlightBooking::find($order->post_id)->update(['status' => 1]);
        return true;
    }

    public function pupilageBack($order)
    {
        $pupil = Pupil::find($order->post_id);
        $pupil->status = 4; $pupil->paid = 1; $pupil->save();
        return true;
    }

    public function checkPayStack($reference)
    {
        $client = new Client();
        $base_url = 'https://api.paystack.co/transaction/verify/'.$reference;

        $result = $client->get($base_url, [
            'headers' => [
                'Authorization' => "Bearer ". env('PAYSTACK_SECRET_KEY'),
            ]
        ])->getBody();
        $mydata = json_decode($result);
        $data = (array)((array)$mydata)['data'];
        $status = $data['status']; //failed, success or abandoned
        $metadata = (array)$data['metadata'];

        return [
            'status' => $status,
            'type' => $metadata['type'] ?? '',
            'post_id' => $metadata['post_id'] ?? ''
        ];
    }
}
