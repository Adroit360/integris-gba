@extends('layouts.app')

@section('content')

<div class="row gba-locator">
    <div class="col-md-8 c-card--responsive offset-md-2 u-mb-large">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">&nbsp;</h2>
        <form method="POST" action="{{ route('upSettings') }}">
            {{ csrf_field() }}
            <table class="c-table">
                <caption class="c-table__title u-text-center">
                    Lawyer Locator Settings
                </caption>
                <thead class="c-table__head c-table__head--slim">
                    <tr class="c-table__row">
                    <th class="c-table__cell c-table__cell--head">&nbsp;</th>
                    @foreach (locCat() as $cat)
                        @continue ($cat == 'GLC')
                        <th class="c-table__cell c-table__cell--head">{{ upperSnake($cat) }}</th>
                    @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach (locatorSettings() as $setting)
                        <tr class="c-table__row u-text-center">
                            <td class="c-table__cell">{{ upperSnake($setting) }}</td>
                            @foreach (locCat() as $cat)
                                @continue ($cat == 'GLC')
                                <td class="c-table__cell">
                                    @if (disabledSetting($setting, $cat))
                                        <div class="c-switch is-disabled">
                                            <input class="c-switch__input" id="switch3" type="checkbox">
                                        </div>
                                    @else
                                        <div class="c-switch {{ !showSetting($cat.'.'.$setting) ? 'is-active' : '' }}">
                                            <input class="c-switch__input" name="{{ $cat.'['.$setting.']' }}]" value="true" type="checkbox" {{ !showSetting($cat.'.'.$setting) ? 'checked' : '' }}>
                                        </div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="u-text-center u-mt-small">
                <button class="c-btn c-btn--primary" type="submit">Update Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection