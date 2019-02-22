@extends('voyager::master')

@section('page_title', __('voyager::generic.'.(isset($dataTypeContent->id) ? 'edit' : 'add')).' '.$dataType->display_name_singular)

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@stop

@section('page_header')
    <h1 class="page-title">
        <i class="{{ $dataType->icon }}"></i>
        {{ __('voyager::generic.'.(isset($dataTypeContent->id) ? 'edit' : 'add')).' '.$dataType->display_name_singular }}
    </h1>
@stop

@section('content')
    <div class="page-content container-fluid">
        <form class="form-edit-add" role="form"
              action="{{ (isset($dataTypeContent->id)) ? route('voyager.'.$dataType->slug.'.update', $dataTypeContent->id) : route('voyager.'.$dataType->slug.'.store') }}"
              method="POST" enctype="multipart/form-data" autocomplete="off">
            <!-- PUT Method if we are editing -->
            @if(isset($dataTypeContent->id))
                {{ method_field("PUT") }}
            @endif
            {{ csrf_field() }}

            <div class="row">
                <div class="col-md-8">
                    <div class="panel panel-bordered">
                    {{-- <div class="panel"> --}}
                        @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="panel-body">
                            <div class="form-group">
                                <label for="name">Namn</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Namn"
                                       value="@if(isset($dataTypeContent->name)){{ $dataTypeContent->name }}@endif">
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email"
                                       value="@if(isset($dataTypeContent->email)){{ $dataTypeContent->email }}@endif">
                            </div>

                            <div class="form-group">
                                <label for="password">Lösenord</label>
                                @if(isset($dataTypeContent->password))
                                    <br>
                                    <small>Lämna tomt för att behålla samma lösenord.</small>
                                @endif
                                <input type="password" class="form-control" id="password" name="password" value="" autocomplete="new-password">
                            </div>

                            @can('editRoles', $dataTypeContent)
                                <div class="form-group">
                                    <label for="default_role">Roll</label>
                                    @php
                                        $dataTypeRows = $dataType->{(isset($dataTypeContent->id) ? 'editRows' : 'addRows' )};

                                        $row     = $dataTypeRows->where('field', 'user_belongsto_role_relationship')->first();
                                        $options = json_decode($row->details);
                                    @endphp
                                    @include('voyager::formfields.relationship')
                                </div>
                                {{--<!-- <div class="form-group">
                                    <label for="additional_roles">{{ __('voyager::profile.roles_additional') }}</label>
                                    @php
                                        $row     = $dataTypeRows->where('field', 'user_belongstomany_role_relationship')->first();
                                        $options = json_decode($row->details);
                                    @endphp
                                    @include('voyager::formfields.relationship')
                                </div> -->--}}
                            @endcan
                            @php
                            if (isset($dataTypeContent->locale)) {
                                $selected_locale = $dataTypeContent->locale;
                            } else {
                                $selected_locale = config('app.locale', 'en');
                            }

                            @endphp
                            {{--<div class="form-group">
                                <label for="locale">{{ __('voyager::generic.locale') }}</label>
                                <select class="form-control select2" id="locale" name="locale">
                                    @foreach (Voyager::getLocales() as $locale)
                                    <option value="{{ $locale }}"
                                    {{ ($locale == $selected_locale ? 'selected' : '') }}>{{ $locale }}</option>
                                    @endforeach
                                </select>
                            </div>--}}

                            <!-- Språk -->
                            <div class="form-group">
                                <label for="language">Språk</label>
                                <select class="form-control select2" id="language" name="language">
                                    <option value="">Alla</option>
                                    @foreach ($languages as $language)
                                    <option value="{{ $language->code }}"
                                    {{ ($language->code == $dataTypeContent->language ? 'selected' : '') }}>{{ $language->code }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- End -->
                            @php
                            if ($dataTypeContent->end) {
                                $endDate = date("Y-m-d", strtotime($dataTypeContent->end));
                            }
                            else {
                                $endDate = null;
                            }
                            @endphp
                            <div class="form-group">
                                <label for="endInput">Utgångsdatum</label>
                                <input type="date" class="form-control datepickerInput" name="endInput" placeholder="slutdatum" value="{{ $endDate }}">
                                <input type="hidden" class="form-control datepicker" name="end" value="{{ $endDate }}">
                            </div>

                            <!-- Paygate -->
                            <div class="form-group">
                                <label for="paygate">Betalningsmetod</label>
                                <input type="text" class="form-control" name="paygate" placeholder="Paygate" value="{{$dataTypeContent->paygate}}">
                            </div>
    
                            <!-- Stripe Payment Id -->
                            <div class="form-group">
                                <label for="stripe_payment_id">Stripe betalningsid</label>
                                <input type="text" class="form-control" name="stripe_payment_id" placeholder="Stripe Payment Id" value="{{$dataTypeContent->stripe_payment_id}}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="panel panel panel-bordered panel-warning">
                        <div class="panel-body">
                            <div class="form-group">
                                @if(isset($dataTypeContent->avatar))
                                    <img src="{{ filter_var($dataTypeContent->avatar, FILTER_VALIDATE_URL) ? $dataTypeContent->avatar : Voyager::image( $dataTypeContent->avatar ) }}" style="width:200px; height:auto; clear:both; display:block; padding:2px; border:1px solid #ddd; margin-bottom:10px;" />
                                @endif
                                <input type="file" data-name="avatar" name="avatar">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary pull-right save">
                {{ __('voyager::generic.save') }}
            </button>
        </form>

        <iframe id="form_target" name="form_target" style="display:none"></iframe>
        <form id="my_form" action="{{ route('voyager.upload') }}" target="form_target" method="post" enctype="multipart/form-data" style="width:0px;height:0;overflow:hidden">
            {{ csrf_field() }}
            <input name="image" id="upload_file" type="file" onchange="$('#my_form').submit();this.value='';">
            <input type="hidden" name="type_slug" id="type_slug" value="{{ $dataType->slug }}">
        </form>
    </div>
@stop

@section('javascript')
    <script>
        function prepareTime() {
            var currentValue = $('.datepickerInput').val();
            if (currentValue === '') {
                currentValue = null;
            }
            else {
                currentValue = currentValue + ' 00:00:00';
            }
            $('.datepicker').val(currentValue);
            $('#date').html(currentValue);
        }
        $('document').ready(function () {
            $('.toggleswitch').bootstrapToggle();

            $('select[name="role_id"] option').each(function(i, e) {
                if (e.innerHTML === 'Administrator') {
                    e.remove();
                }
            })

            $('.save').on('mouseover', function() {
                prepareTime();
            });
            $('.form-edit-add').on('submit', function(e) {
                prepareTime();
            });
        });
    </script>
@stop
