@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center" style="margin-top: -25px;">Programme & Order of Proceedings</h2>

        {{-- <div class="c-card u-p-medium" data-mh="main-graphs" style="height: 474px;"> --}}

            {{-- <h3 class="u-mb-small u-text-center">Programme & Order of Proceedings</h3> --}}
            <div class="c-tabs u-mb-large"> 
                <ul class="c-tabs__list nav nav-tabs" id="myTab" role="tablist">
                    <li><a class="c-tabs__link active" id="sunday-tab" data-toggle="tab" href="#sunday" role="tab" aria-controls="sunday" aria-selected="true">Sun, Sept. 12</a></li>

                    <li><a class="c-tabs__link" id="monday-tab" data-toggle="tab" href="#monday" role="tab" aria-controls="monday" aria-selected="false">Mon, Sept. 13</a></li>

                    <li><a class="c-tabs__link" id="tuesday-tab" data-toggle="tab" href="#tuesday" role="tab" aria-controls="tuesday" aria-selected="false">Tues, Sept. 14</a></li>

                    <li><a class="c-tabs__link" id="wednesday-tab" data-toggle="tab" href="#wednesday" role="tab" aria-controls="wednesday" aria-selected="false">Wed, Sept. 15</a></li>

                    <li><a class="c-tabs__link" id="thursday-tab" data-toggle="tab" href="#thursday" role="tab" aria-controls="thursday" aria-selected="false">Thurs, Sept. 16</a></li>

                    <li><a class="c-tabs__link" id="friday-tab" data-toggle="tab" href="#friday" role="tab" aria-controls="friday" aria-selected="false">Fri, Sept. 17</a></li>
                </ul>
                <div class="c-tabs__content tab-content" id="nav-tabContent">
                    <div class="c-tabs__pane active" id="sunday" role="tabpanel" aria-labelledby="sunday-tab">

                        <table class="outline-table">
                            <tr>
                                <td>08.30</td>
                                <td>-</td>
                                <td>Church Service at Fountain Gate Chapel, Bolgatanga for the GBA National Executive Committee and members of the Upper East Bar
                                    <br/>
                                    <br/>
                                    <p>Facebook Link: <a href="https://www.facebook.com/ghanabarassociation">https://www.facebook.com/ghanabarassociation</a></p>
                                    <br/>
                                </td>
                            </tr>
                            <tr>
                                <td>13.00</td>
                                <td>-</td>
                                <td>Arrival of members</td>
                            </tr>

                            <tr>
                                <td>15.00</td>
                                <td>-</td>
                                <td>Courtesy call by members of the GBA National Council on Tongo-Rana Kubilsong Nalebegtan</td>
                            </tr>

                            <tr>
                                <td>16.00</td>
                                <td>-</td>
                                <td>Courtesy call by members of the GBA National Council on the Regional Minister ,Hon. Stephen Yakubu</td>
                            </tr>

                            <tr>
                                <td>17.00</td>
                                <td>-</td>
                                <td>GBA National Council Meeting at  Doxa Court (located at the Doctors’ Bungalows along the Bongo Road</td>
                            </tr>

                            <tr>
                                <td>18.00</td>
                                <td>-</td>
                                <td>Dinner for members of the GBA National Council hosted by The President of The Upper East Region Bar at his Residence</td>
                            </tr>

                            <tr>
                                <td>19.00</td>
                                <td>-</td>
                                <td>Zaare (Welcome) Night at  Comme Çi Comme ÇaHote</td>
                            </tr>

                        </table>

                        <h2 class="u-h3">CONFERENCE RAPPORTEURS</h2>

                        <ul class="u-mb-small">
                            <li>Victor Brobbey Esq</li>
                            <li>Dennis Adjei Dwomoh Esq.</li>
                            <li>Reginald Nii Odoi Esq.</li>
                            <li>Kwaku Attakora Dwomoh Esq.</li>
                            <li>Miss Esther Kumah</li>
                            <li>Priscilla Lartey</li>
                        </ul>
                    </div>

                    <div class="c-tabs__pane" id="monday" role="tabpanel" aria-labelledby="monday-tab">

                        <h2 class="u-h3">(DRESS CODE - STRICTLY BUSINESS SUIT AND CONFERENCE TAG)</h2>

                        <p>Youtube Link: <a href="https://www.youtube.com/channel/UCsKK9tSdME8zDJYtNE98tkQ">https://www.youtube.com/channel/UCsKK9tSdME8zDJYtNE98tkQ</a></p>
                        <br>

                        <div class="zoom-section">
                            <p><strong>Zoom link:</strong></p> 
                            <p>GBA CONFERENCE OPENING CEREMONY via Zoom Webinar.</p>
                            <br>
                            <p>Topic: Opening Ceremony</p>
                            <p>Date:  September 13, 2021</p>
                            <p>Time:  10:00 AM Greenwich Mean Time</p>
                            <p>Speaker: Various</p>
                            <br>
                            <p><strong>Join the webinar:</strong></p>
                            <p><a target="_blank" href="https://us06web.zoom.us/j/86540159852?pwd=TDZYOTJrSy8wWFNzTlNYenZIUFdXdz09">https://us06web.zoom.us/j/86540159852?pwd=TDZYOTJrSy8wWFNzTlNYenZIUFdXdz09</a></p>
                            <br>
                            <p>Webinar ID:   865 4015 9852</p>
                            <p>Passcode:   conference</p>
                        </div>

                        <table class="outline-table">
                            <tr>
                                <td>8.30am</td>
                                <td>-</td>
                                <td>Arrival of Members</td>
                            </tr>
                            <tr>
                                <td>9.00am</td>
                                <td>-</td>
                                <td>Arrival of Invited Guests</td>
                            </tr>
                            <tr>
                                <td>9.30am</td>
                                <td>-</td>
                                <td>Arrival of all Dignitaries</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>-</td>
                                <td>Arrival of the Attorney General and Minister for Justice of the Republic of Ghana, Godfred Yeboah Dame Esq.</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>-</td>
                                <td>Arrival of the Chief Justice of the Republic of Ghana, His Lordship Justice Kwasi Anin Yeboah</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>-</td>
                                <td>Arrival of the President of the Republic of Ghana, His Excellency Nana Addo Dankwa Akufo-Addo</td>
                            </tr>
                            <tr>
                                <td>10.10am</td>
                                <td>-</td>
                                <td>Opening Prayer by Rev. Eastwood Anaba (Founder and President of the Eastwood Anaba Ministries)</td>
                            </tr>
                            <tr>
                                <td>10.15am</td>
                                <td>-</td>
                                <td>Welcome Address by the Upper East Regional President of the Ghana Bar Association, Amoak Afoko Esq.</td>
                            </tr>
                            <tr>
                                <td>10.25am</td>
                                <td>-</td>
                                <td>Address by the Upper East Regional Minister, Hon. Stephen Yakubu</td>
                            </tr>
                            <tr>
                                <td>10.35am</td>
                                <td>-</td>
                                <td>Address by the Honourable Attorney General and Minister or Justice, Godfred Yeboah Dame Esq.</td>
                            </tr>
                            <tr>
                                <td>10.50am</td>
                                <td>-</td>
                                <td>Address and Formal Opening of Conference by His Lordship Justice Kwasi Anin Yeboah, Chief Justice of the Republic of Ghana</td>
                            </tr>
                            <tr>
                                <td>11.05am</td>
                                <td>-</td>
                                <td>Address by the Hon. Speaker of Parliament, Rt. Hon. Alban Bagbin.</td>
                            </tr>
                            <tr>
                                <td>11.20am</td>
                                <td>-</td>
                                <td>Address by the GBA National President, Mr. Anthony Forson Jnr.</td>
                            </tr>
                            <tr>
                                <td>11.40am</td>
                                <td>-</td>
                                <td>Musical Interlude by Kusasi Group</td>
                            </tr>
                            <tr>
                                <td>11.50am</td>
                                <td>-</td>
                                <td>Address by Special Guest of Honour, the President of the Republic of Ghana, His Excellency Nana Addo Dankwa Akufo-Addo</td>
                            </tr>
                            <tr>
                                <td>12.20pm</td>
                                <td>-</td>
                                <td>Announcements by the GBA Secretary (Upper East Region)</td>
                            </tr>
                            <tr>
                                <td>12.25pm</td>
                                <td>-</td>
                                <td>Closing Prayer by Regional Imam (Alhaji Yussif Adams)</td>
                            </tr>
                            <tr>
                                <td>12.45pm</td>
                                <td>-</td>
                                <td>Lunch at GNAT Hall (Location Yikine)</td>
                            </tr>
                        </table>

                        <h3>NO AFTERNOON SESSION</h3>

                        <h3>EVENING SESSION</h3>

                        <table class="outline-table">
                            <tr>
                                <td>19.00hrs</td>
                                <td>-</td>
                                <td>Cocktail Reception hosted by the Regional Minister at the Residency
                                    <br>(ATTIRE: SMART CASUAL AND CONFERENCE TAGS)
                                    <br>After Party (optional) - Night Club at Akayet Pub, JC Club  Wintex Plaza, Pappy’s ,New Life Line.
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="c-tabs__pane" id="tuesday" role="tabpanel" aria-labelledby="tuesday-tab">
                        <h3>(DRESS CODE - STRICTLY BUSINESS SUIT AND CONFERENCE TAGS)</h3>

                        <table class="outline-table">
                            <tr>
                                <td>08.00hrs</td>
                                <td>-</td>
                                <td>Women’s Forum at Fountain Gate Church — ZOOM</td>
                            </tr>
                        </table>

                        <div class="zoom-section">
                            <p>GBA Conference Women’s Forum via Zoom Webinar.</p>
                            <br/>
                            <p>Topic: Women’s Forum</p>
                            <p>Date:  September 14, 2021</p>
                            <p>Time:  08:00 AM Greenwich Mean Time</p>
                            <br/>
                            <p>Join the webinar:</p>
                            <p><a target="_blank" href="https://us06web.zoom.us/j/86131166567?pwd=RXBWNnBRejROb21KZDBtUWRxclZVZz09">https://us06web.zoom.us/j/86131166567?pwd=RXBWNnBRejROb21KZDBtUWRxclZVZz09</a></p>
                            <br/>
                            <p>Webinar ID:   861 3116 6567</p>
                            <p>Passcode:   conference</p>
                        </div>

                        <table class="outline-table">
                            <tr>
                                <td>
                                    09.00hrs
                                </td>
                                <td>-</td>
                                <td>
                                    <p>LECTURE AT FOUNTAIN GATE CHURCH on</p>
                                    <p>Conference Theme - “Ensuring an Increase in Revenue Mobilisation for the purpose of National Development Through Taxation; The Role of the Lawyer”</p>
                                    <br/>
                                    <p><strong>Speaker</strong></p>
                                    <p>Dr. Ali Nakyea</p>
                                    <p>Ali Nakyea & Associates</p>
                                    <br/>
                                    <p><strong>Venue</strong></p>
                                    <p>Fountain Gate Church, Bolgatanga</p>
                                    <br/>
                                    <p><strong>Moderator</strong></p>
                                    <p>Frank W.K. Beecham</p>
                                    <p>Bram-Larbi, Beecham & Co</p>
                                    <br>
                                    <div class="zoom-section">
                                        <p>GBA LECTURE on Conference Theme via Zoom Webinar.</p>
                                        <br/>
                                        <p>Topic: "Ensuring an Increase in Revenue</p>
                                        <p>Mobilisation for the purpose of National Development</p>
                                        <p>Through Taxation; The Role of the Lawyer"</p>
                                        <p>Date:  September 14, 2021</p>
                                        <p>Time:  09:00 AM Greenwich Mean Time</p>
                                        <p>Speaker: Dr. Ali Nakyea, Ali Nakyea & Associates</p>
                                        <p>Moderator: Frank W.K. Beecham, Bram-Larbi, Beecham & Co</p>
                                        <br/>
                                        <p>Join the webinar:</p>
                                        <p><a target="_blank" href="https://us06web.zoom.us/j/89798163127?pwd=dER0NU84TzEwWkgxTEZSYVUyS1V5UT09">https://us06web.zoom.us/j/89798163127?pwd=dER0NU84TzEwWkgxTEZSYVUyS1V5UT09</a></p>
                                        <br/>
                                        <p>Webinar ID:   897 9816 3127</p>
                                        <p>Passcode:   conference</p>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>10.30hrs</td>
                                <td>-</td>
                                <td>
                                    Tea break

                                </td>
                            </tr>
                            <tr>
                                <td>11.00hrs</td>
                                <td>-</td>
                                <td>
                                    <p>CLE SESSION 1 (PLENARY)</p>
                                    <br>
                                    <p>Topic : The Mandate and Jurisdiction of the ECOWAS Court</p>
                                    <p>Of Justice</p>
                                    <br/>
                                    <p>Venue</p>
                                    <p>Fountain Gate Chapel</p>
                                    <br/>
                                    <p>Speaker</p>
                                    <p>Hon Justice Edward Amoako Asante ,</p>
                                    <p>President, ECOWAS Court of Justice</p>
                                    <br/>
                                    <p>Moderator</p>
                                    <p>William Orleans Oduro Esq., National Vice President, GBA</p>

                                    <div class="zoom-section">
                                        <p>GBA Conference CLE SESSION 1 (PLENARY) via Zoom Webinar.</p>
                                        <br/>
                                        <p>Topic: "The Mandate and Jurisdiction of the ECOWAS Court Of Justice"</p>
                                        <p>Date:  September 14, 2021</p>
                                        <p>Time:  11:00 AM Greenwich Mean Time</p>
                                        <p>Speaker: Hon Justice Edward Amoako Asante (President, ECOWAS Court of Justice)</p>
                                        <p>Moderator: William Orleans Oduro Esq., National Vice President, GBA</p>
                                        <br/>
                                        <p>Join the webinar:</p>
                                        <p><a target="_blank" href="https://us06web.zoom.us/j/88511772540?pwd=VThqYVFHQm5JTXdTS3BESk9sZUtGUT09">https://us06web.zoom.us/j/88511772540?pwd=VThqYVFHQm5JTXdTS3BESk9sZUtGUT09</a></p>
                                        <br/>
                                        <p>Webinar ID:   885 1177 2540</p>
                                        <p>Passcode:   conference</p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>13.00hrs</td>
                                <td>-</td>
                                <td>
                                    Lunch (Lunch at Fountain Gate Chapel)
                                </td>
                            </tr>
                            <tr>
                                <td>14.30hrs</td>
                                <td>-</td>
                                <td>
                                    <p>CLE SESSION 2 (BREAKOUT SESSION)</p>
                                    <br/>
                                    <p>Topic</p>
                                    <p>Witness Statements as Evidence in Chief and Case</p>
                                    <p>Management by Judges under C.I. 47 as amended by</p>
                                    <p>C.I. 87 –Challenges and Solutions</p>
                                    <br/>
                                    <p>Venue</p>
                                    <p>Fountain Gate Chapel</p>
                                    <br/>
                                    <p>Speaker</p>
                                    <p>Justice Sir Dennis Adjei, FGA, Justice of the Court of Appeal and</p>
                                    <p>Senior Lecturer, Ghana School of Law</p>
                                    <br/>
                                    <p>Moderator</p>
                                    <p>Mrs. Yaa Onyameye Gyakobo, National PRO, GBA</p>

                                    <div class="zoom-section">
                                        <p>GBA Conference CLE SESSION 2 (BREAKOUT SESSION) via Zoom Webinar.</p>
                                        <br/>
                                        <p>Topic: "Witness Statements as Evidence in Chief and Case Management by Judges under C.I. 47 as amended by C.I. 87 –Challenges and Solutions"</p>
                                        <p>Date:  September 14, 2021</p>
                                        <p>Time:  02:30 PM Greenwich Mean Time</p>
                                        <p>Speaker: Justice Sir Dennis Adjei, FGA, Justice of the Court of Appeal and</p>
                                        <p>Senior Lecturer, Ghana School of Law</p>
                                        <p>Moderator: Mrs. Yaa Onyameye Gyakobo, National PRO, GBA</p>
                                        <br/>
                                        <p>Join the webinar:</p>
                                        <p><a target="_blank" href="https://us06web.zoom.us/j/83704904430?pwd=NWpxb2Q4R2tFemVLK2x2dlRKOHlHdz09">https://us06web.zoom.us/j/83704904430?pwd=NWpxb2Q4R2tFemVLK2x2dlRKOHlHdz09</a></p>
                                        <br/>
                                        <p>Webinar ID:   837 0490 4430</p>
                                        <p>Passcode:   conference</p>
                                    </div>

                                    <div>
                                        <p>Topic</p>
                                        <p>Disclosures, Witness Statements and Case Management</p>
                                        <p>in Criminal Trials</p>
                                        <br/>
                                        <p>Venue</p>
                                        <p>Fountain Gate Chapel</p>
                                        <br/>
                                        <p>Speaker</p>
                                        <p>Justice Afia Serwaa Asare Botwe, Justice of the High Court</p>
                                        <br/>
                                        <p>Moderator</p>
                                        <p>Samuel K Agbottah Esq., President Western Region Bar</p>
                                    </div>

                                    <div class="zoom-section">
                                        <p>GBA Conference CLE SESSION 2 (BREAKOUT SESSION) via Zoom Webinar.</p>
                                        <br/>
                                        <p>Topic: "Disclosures, Witness Statements and Case Management in Criminal Trials"</p>
                                        <p>Date:  September 14, 2021</p>
                                        <p>Time:  02:30 PM Greenwich Mean Time</p>
                                        <p>Speaker: Justice Serwaa Asare Botwe, Justice of the High Court</p>
                                        <p>Moderator: Samuel K Agbottah Esq., President Western Region Bar</p>
                                        <br/>
                                        <p>Join the webinar:</p>
                                        <p><a target="_blank" href="https://us06web.zoom.us/j/89898274267?pwd=ZUlMZ0FhYlZ4dTlNSnBNMzByK09WZz09">https://us06web.zoom.us/j/89898274267?pwd=ZUlMZ0FhYlZ4dTlNSnBNMzByK09WZz09</a></p>
                                        <br/>
                                        <p>Webinar ID:   898 9827 4267</p>
                                        <p>Passcode:   conference</p>
                                    </div>



                                </td>
                            </tr>
                            <tr>
                                <td>15.30hrs</td>
                                <td>-</td>
                                <td>
                                    <div>
                                        <p>CLE SESSION 3 (BREAKOUT SESSION)</p>
                                        <br/>
                                        <p>Topic</p>
                                        <p>Intestate Succession Bill – What Changes does it Propose?</p>
                                        <br/>
                                        <p>Speaker</p>
                                        <p>Mrs. Sheila Minkah-Premo, Apex Law Consult</p>
                                        <br/>
                                        <p>Venue</p>
                                        <p>Fountain Gate Chapel</p>
                                        <br/>
                                        <p>Moderator</p>
                                        <p>Nana Kegya Appiah-Adu, Vice President, Women’s Forum</p>
                                    </div>

                                    <div class="zoom-section">
                                        <p>GBA Conference CLE SESSION 3 (BREAKOUT SESSION) via Zoom Webinar.</p>
                                        <br/>
                                        <p>Topic: "Intestate Succession Bill – What Changes does it Propose?"</p>
                                        <p>Date:  September 14, 2021</p>
                                        <p>Time:  3:30 PM Greenwich Mean Time</p>
                                        <p>Speaker: Mrs. Sheila Minkah-Premo, Apex Law Consult</p>
                                        <p>Moderator: Nana Kegya Appiah-Adu, Vice President, Women’s Forum</p>
                                        <br/>
                                        <p>Join the webinar:</p>
                                        <p><a target="_blank" href="https://us06web.zoom.us/j/84762471510?pwd=T2hEbEtKZEMwRktOQkl5d25odng4dz09">Intestate Succession Bill – What Changes does it Propose? [ zoom link]</a></p>
                                        <br/>
                                        <p>Webinar ID:   847 6247 1510</p>
                                        <p>Passcode:   conference</p>

                                    </div>


                                    <div>
                                        <p>Topic</p>
                                        <p>Enhancing Legal Services Delivery Through the</p>
                                        <p>Introduction of Paralegal Practice in the Ghana</p>
                                        <p>Legal System.</p>
                                        <br/>
                                        <p>Speaker</p>
                                        <p>Dr. Isidore Tuffuor, Gimpa Law School</p>
                                        <br/>
                                        <p>Venue</p>
                                        <p>Fountain Gate Chapel</p>
                                        <br/>
                                        <p>Moderator</p>
                                        <p>Clement Eledi Esq. President Upper West Bar</p>
                                    </div>

                                    <div class="zoom-section">
                                        <p>GBA Conference CLE SESSION 3 (BREAKOUT SESSION) via Zoom Webinar.</p>
                                        <br/>
                                        <p>Topic: "Enhancing Legal Services Delivery Through the Introduction of Paralegal Practice in the Ghana Legal System."</p>
                                        <p>Date:  September 14, 2021</p>
                                        <p>Time:  3:30 PM Greenwich Mean Time</p>
                                        <p>Speaker: Dr. Isidore Tuffuor, Gimpa Law School</p>
                                        <p>Moderator: Clement Eledi Esq. President Upper West Bar</p>
                                        <br/>
                                        <p>Join the webinar:</p>
                                        <p><a target="_blank" href="https://us06web.zoom.us/j/89711446832?pwd=K2cvU2NsZGFOQlpXdUw1dHF6K01NZz09">https://us06web.zoom.us/j/89711446832?pwd=K2cvU2NsZGFOQlpXdUw1dHF6K01NZz09</a></p>
                                        <br/>
                                        <p>Webinar ID:   897 1144 6832</p>
                                        <p>Passcode:   conference</p>
                                    </div>




                                </td>
                            </tr>
                            <tr>
                                <td>16.30hrs</td>
                                <td>-</td>
                                <td>
                                    Summation on CLE Sessions by the Rapporteurs
                                    <div class="zoom-section">
                                        <p>GBA Summation on CLE Sessions via Zoom Webinar.</p>
                                        <br/>
                                        <p>Topic: "Summation on CLE Sessions by the Rapporteurs"</p>
                                        <p>Date:  September 14, 2021</p>
                                        <p>Time:  4:30 PM Greenwich Mean Time</p>
                                        <p>Speaker: RAPPORTEURS</p>
                                        <br/>
                                        <p>Join the webinar:</p>
                                        <p><a target="_blank" href="https://us06web.zoom.us/j/86422536305?pwd=MWJCcTBsVkEwRE9wQ1htU2JIejIzdz09">Summation on CLE Sessions by the Rapporteurs [zoom link]</a></p>
                                        <br/>
                                        <p>Webinar ID:   864 2253 6305</p>
                                        <p>Passcode:   conference</p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>19.00hrs</td>
                                <td>-</td>
                                <td> Happy Night: Live Band (Atula Hotel)
                                    <br>
                                    <h3>(ATTIRE: SMART CASUAL)</h3>
                                </td>

                            </tr>
                        </table>

                    </div>

                    <div class="c-tabs__pane" id="wednesday" role="tabpanel" aria-labelledby="wednesday-tab">
                        <table class="outline-table">
                            <tr>
                                <td>06.15hrs</td>
                                <td>-</td>
                                <td>Health Walk
                                    <h3>(Participants to converge at Fountain Gate Chapel)</h3>
                                </td>
                            </tr>
                            <tr>
                                <td>9.00hrs</td>
                                <td>-</td>
                                <td>GBA Elections</td>
                            </tr>
                        </table>
                        <div class="zoom-section">
                            <p>GBA ELECTION INTRODUCTION via Zoom Webinar.</p>
                            <br/>
                            <p>Topic: GBA Elections</p>
                            <p>Date:  September 15, 2021</p>
                            <p>Time:  09:00 AM Greenwich Mean Time</p>
                            <p>Speakers: CANDIDATES</p>
                            <br/>
                            <p>Join the webinar:</p>
                            <p><a target="_blank" href="https://us06web.zoom.us/j/83311976848?pwd=emFoQ2ppVjJqNXdqcW5saEJNVCtDUT09">GBA Elections [zoom link]</a></p>
                            <br/>
                            <p>Webinar ID:   833 1197 6848</p>
                            <p>Passcode:   conference</p>

                        </div>
                        <table class="outline-table">
                            <tr>
                                <td>10:00hrs</td>
                                <td>-</td>
                                <td>Health Talk (while voting is in progress)
                                    <br/>
                                    Moderator: Dr. Alfred Doku
                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    <p>Results of the test</p>
                                    <p>Topic 1: How young is your heart</p>
                                    <p>Speaker: Dr. Alfred Doku</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    <p>Topic 2: Hepatitis and Liver Cancer</p>
                                    <p>Speaker: Dr. Ken Tachie</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    <p>Topic 3: Male Infertility</p>
                                    <p>Speaker: Dr. Toboh</p>
                                    <br>
                                </td>
                            </tr>
                        </table>

                        <div class="zoom-section">
                            <p>GBA Conference Health Talk via Zoom Webinar.</p>
                            <br/>
                            <p>Topic: Health Talk</p>
                            <p>Date:  September 15, 2021</p>
                            <p>Time:  10:00 AM Greenwich Mean Time</p>
                            <p>Speakers: Dr. Alfred Doku, Dr. Ken Tachie, Dr. Toboh</p>
                            <p>Moderator: Dr. Alfred Doku</p>
                            <br/>
                            <p>Join the webinar:</p>
                            <p><a target="_blank" href="https://us06web.zoom.us/j/85961063400?pwd=UGQyTDFWYndiM1I5SEhaZU9zQ2lPQT09">Various Health Talk [zoom link]</a></p>
                            <br/>
                            <p>Webinar ID:   859 6106 3400</p>
                            <p>Passcode:   conference</p>
                        </div>

                        <h3>PLENARY SESSION</h3>
                        <table class="outline-table">
                            <tr>
                                <td>11.00hrs</td>
                                <td>-</td>
                                <td>Presentation by University of Ghana Law School</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>-</td>
                                <td>Presentation by Enterprise Group</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>-</td>
                                <td>Consideration and adoption of minutes of previous conference and any matters arising therefrom
                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    Consideration and adoption of General Council Report and any matters arising therefrom
                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    Consideration of Regional Bar Reports

                                    <div class="zoom-section">
                                        <p>GBA PLENARY SESSION via Zoom Webinar.</p>
                                        <br/>
                                        <p>Topic: Various Reports</p>
                                        <p>Date:  September 15, 2021</p>
                                        <p>Time:  11:00 AM Greenwich Mean Time</p>
                                        <p>Afternoon Session 2:00 PM</p>
                                        <br/>
                                        <p>Join the webinar:</p>
                                        <p><a target="_blank" href="https://us06web.zoom.us/j/85413388080?pwd=eTE4UFNGYkFuMmszTFd0dTluNHk1QT09">https://us06web.zoom.us/j/85413388080?pwd=eTE4UFNGYkFuMmszTFd0dTluNHk1QT09</a></p>
                                        <br/>
                                        <p>Webinar ID:   854 1338 8080</p>
                                        <p>Passcode:   conference</p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>12.00hrs</td>
                                <td>-</td>
                                <td>Lunch at Lunch at Fountain Gate Chapel
                                    <br/>
                                    <h3>AFTERNOON SESSION</h3>
                                </td>
                            </tr>
                            <tr>
                                <td>14.00hrs</td>
                                <td>-</td>
                                <td>Consideration of Regional Bar Reports (Continuation)

                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    Consideration of Bar Committee Reports

                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    Continuation of Reports of GBA Representatives on Statutory Bodies

                                    <div class="zoom-section">
                                        <p>GBA PLENARY SESSION via Zoom Webinar.</p>
                                        <br/>
                                        <p>Topic: Various Reports</p>
                                        <p>Date:  September 15, 2021</p>
                                        <p>Time:  11:00 AM Greenwich Mean Time</p>
                                        <p>Afternoon Session 2:00 PM</p>
                                        <br/>
                                        <p>Join the webinar:</p>
                                        <p><a target="_blank" href="https://us06web.zoom.us/j/85413388080?pwd=eTE4UFNGYkFuMmszTFd0dTluNHk1QT09">https://us06web.zoom.us/j/85413388080?pwd=eTE4UFNGYkFuMmszTFd0dTluNHk1QT09</a></p>
                                        <br/>
                                        <p>Webinar ID:   854 1338 8080</p>
                                        <p>Passcode:   conference</p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>15.00 hrs</td>
                                <td>-</td>
                                <td>Matters affecting the Bar and the Legal Profession:-
                                    <p>(i)</p>
                                    <p>(ii)</p>   
                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    Matters affecting the Nation:-

                                    <p>(i)</p>
                                    <p>(ii)</p> 

                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    Report of the National Treasurer and Audited Accounts 2020/2021

                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    Appointment of Auditors for 2021/2022 

                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    Announcement of venue for 2022/2023 Conference
                                </td>
                            </tr>
                            <tr>
                                <td>
                                </td>
                                <td>-</td>
                                <td>
                                    Declaration of Election Results
                                </td>
                            </tr>
                        </table>

                        <div class="zoom-section">
                            <p>GBA PLENARY SESSION via Zoom Webinar.</p>
                            <br/>
                            <p>Topic: Various Reports + Elections</p>
                            <p>Date:  September 15, 2021</p>
                            <p>Time:  02:00 PM Greenwich Mean Time</p>
                            <p>Afternoon Session 3:00 PM</p>
                            <br/>
                            <p>Join the webinar:</p>
                            <p><a target="_blank" href="https://us06web.zoom.us/j/87225191051?pwd=OUlFVno2L0RHN0V0cjBsdmNwLzEyUT09">Various Reports + Elections [zoom link]</a></p>
                            <br/>
                            <p>Webinar ID:   872 2519 1051</p>
                            <p>Passcode:   conference</p>
                        </div>

                        <table class="outline-table">
                            <tr>
                                <td>19.00hrs</td>
                                <td>-</td>
                                <td>Black Tie Dinner at Akayet Hotel, Bolgatanga 
                                    <h3>(Attire: Conference tags will be checked and Dress Code is strict)</h3>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="c-tabs__pane" id="thursday" role="tabpanel" aria-labelledby="thursday-tab">
                        <h3>MORNING</h3>
                        <h3>TOURS</h3>

                        <table class="outline-table">
                            <tr>
                                <td>Tour 1</td>
                                <td>-</td>
                                <td> Navrongo Minor Basilica, Paga Crocodile Pond, Pikworo Slave Camp</td>
                            </tr>
                            <tr>
                                <td>Tour 2</td>
                                <td>-</td>
                                <td> Sirigu Women’s Pottery and Art (SWOPA)</td>
                            </tr>
                            <tr>
                                <td>Tour 3</td>
                                <td>-</td>
                                <td> Tengzug Shrines /Bongo Azudoo</td>
                            </tr>
                            <tr>
                                <td>Tour 4</td>
                                <td>-</td>
                                <td>Rice Valleys and Tono Project</td>
                            {{-- <tr>
                                <td>Tour 5</td>
                                <td>-</td>
                                <td> *Trip to Ouagadougou</td>
                            </tr> --}}
                        </table>

                        <h3>(Participants to converge at   Fountain Gate Chapel)</h3>

                    </div>

                    <div class="c-tabs__pane" id="friday" role="tabpanel" aria-labelledby="friday-tab">
                        <table class="outline-table">
                            <tr>
                                <td>07.00am</td>
                                <td>-</td>
                                <td>Food Bazaar at  Comme Çi Comme Ça</td>
                            </tr>
                        </table>
                        <h3>Departure</h3>
                    </div>
                </div>
            </div>
        {{-- </div> --}}

    </div>
</div>
@endsection