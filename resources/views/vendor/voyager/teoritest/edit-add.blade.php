@extends('voyager::master')
@section('content')
	<div class="page-content edit-add container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="panel panel-bordered">
                    <!-- form start -->
                    <form role="form"
                            class="form-edit-add"
                            action="@if(!is_null($dataTypeContent->getKey())){{ route('voyager.'.$dataType->slug.'.update', $dataTypeContent->getKey()) }}@else{{ route('voyager.'.$dataType->slug.'.store') }}@endif"
                            method="POST" enctype="multipart/form-data">
                        <!-- PUT Method if we are editing -->
                        @if(!is_null($dataTypeContent->getKey()))
                            {{ method_field("PUT") }}
                        @endif

                        <!-- CSRF TOKEN -->
                        {{ csrf_field() }}

                        <div class="panel-body">
							<div class="col-sm-12">
								<h2>Teoritest</h2>
							</div>
                            @if (count($errors) > 0)
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Adding / Editing -->
                            @php
                                $dataTypeRows = $dataType->{(!is_null($dataTypeContent->getKey()) ? 'editRows' : 'addRows' )};
                            @endphp

                            @foreach($dataTypeRows as $row)
                                <!-- GET THE DISPLAY OPTIONS -->
                                @php
                                    $options = json_decode($row->details);
                                    $display_options = isset($options->display) ? $options->display : NULL;
                                @endphp
                                @if ($options && isset($options->legend) && isset($options->legend->text))
                                    <legend class="text-{{$options->legend->align or 'center'}}" style="background-color: {{$options->legend->bgcolor or '#f0f0f0'}};padding: 5px;">{{$options->legend->text}}</legend>
                                @endif
                                @if ($options && isset($options->formfields_custom))
                                    @include('voyager::formfields.custom.' . $options->formfields_custom)
                                @else
                                    <div class="form-group @if($row->type == 'hidden') hidden @endif col-md-{{ $display_options->width or 12 }}" @if(isset($display_options->id)){{ "id=$display_options->id" }}@endif>
                                        {{ $row->slugify }}
                                        <label for="name">{{ $row->display_name }}</label>
                                        @include('voyager::multilingual.input-hidden-bread-edit-add')
                                        @if($row->type == 'relationship')
                                            @include('voyager::formfields.relationship')
                                        @else
                                            {!! app('voyager')->formField($row, $dataType, $dataTypeContent) !!}
                                        @endif

                                        @foreach (app('voyager')->afterFormFields($row, $dataType, $dataTypeContent) as $after)
                                            {!! $after->handle($row, $dataType, $dataTypeContent) !!}
                                        @endforeach
                                    </div>
                                @endif
                            @endforeach

                        </div><!-- panel-body -->
						<hr>
                        <div id="questions" class="panel-body">
                            @foreach($questions as $key => $question)
                                <div class="col-sm-12">
                                    <h4>Fråga {{ $key + 1 }}</h4>	
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="name">Question</label>
                                    <input required="" type="text" class="form-control" name="question[]" placeholder="Question" value="{{ $question->question }}">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="name">Image</label>
                                    <input type="file" name="image[]" accept="image/*">
                                </div>
                                <div class="form-group  col-md-12">
                                    <label for="name">Message</label>
                                    <textarea class="form-control" name="message[]" rows="5"></textarea>
                                </div>
                                <div class="form-group col-md-11 col-lg-offset-1">
                                    <h5>Alternativ</h5>
                                    @foreach($question->options as $option)
                                    <div id="options" class="row">
                                        <div class="option-con">
                                            <div class="col-lg-10">
                                                <input class="form-control" type="text" name="option{{ $key }}[]" value="{{ $option->option }}">
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="toggle btn btn-default off" data-toggle="toggle" style="width: 69px; height: 29px;">
                                                    <input type="checkbox" {{ $option->is_right ? 'checked=checked' : '' }} name="is_right[]" class="toggleswitch">
                                                    <div class="toggle-group">
                                                        <label class="btn btn-primary toggle-on">On</label>
                                                        <label class="btn btn-default active toggle-off">Off</label>
                                                        <span class="toggle-handle btn btn-default"></span>
                                                    </div>
                                                </div>
                                                <label for="name">Rätt svar </label><br><br>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    <button class="btn" id="add-option">Nytt alternativ</button>
                                </div>

                                <div class="col-sm-12">
                                    <br>
                                </div>
                            @endforeach
                        </div>
                        <div class="panel-body">
	                        <div class="col-sm-12">
	                        	<button class="btn" id="add-question">Ny fråga</button>
	                        	<hr>
	                        </div>
						</div>

                        <div class="panel-footer">
                            <button type="submit" class="btn btn-primary save">{{ __('voyager::generic.save') }}</button>
                        </div>
                    </form>

                    <iframe id="form_target" name="form_target" style="display:none"></iframe>
                    <form id="my_form" action="{{ route('voyager.upload') }}" target="form_target" method="post"
                            enctype="multipart/form-data" style="width:0;height:0;overflow:hidden">
                        <input name="image" id="upload_file" type="file"
                                 onchange="$('#my_form').submit();this.value='';">
                        <input type="hidden" name="type_slug" id="type_slug" value="{{ $dataType->slug }}">
                        {{ csrf_field() }}
                    </form>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade modal-danger" id="confirm_delete_modal">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"
                            aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><i class="voyager-warning"></i> {{ __('voyager::generic.are_you_sure') }}</h4>
                </div>

                <div class="modal-body">
                    <h4>{{ __('voyager::generic.are_you_sure_delete') }} '<span class="confirm_delete_name"></span>'</h4>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('voyager::generic.cancel') }}</button>
                    <button type="button" class="btn btn-danger" id="confirm_delete">{{ __('voyager::generic.delete_confirm') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Delete File Modal -->
@stop

@section('javascript')
	<script>
        var optionHtml =`
            <div class="option-con">
                <div class="col-lg-10">
                    <input class="form-control" type="text" name="option[]" value="">
                </div>
                <div class="col-lg-2">
                    <div class="toggle btn btn-default off" data-toggle="toggle" style="width: 69px; height: 29px;">
                        <input type="checkbox" name="is_right[]" class="toggleswitch">
                        <div class="toggle-group">
                        <label class="btn btn-primary toggle-on">On</label>
                        <label class="btn btn-default active toggle-off">Off</label>
                        <span class="toggle-handle btn btn-default"></span>
                        </div>
                    </div>
                    <label for="name">Rätt svar </label>
                    <br><br>
                </div>

            </div>
        `;
        $(document).on('click', '#add-option', function(e) {
            e.preventDefault();
            $('#options').append(optionHtml);
        });

        var questionCounter = {{ $questions->count() }};

        
        $(document).on('click', '#add-question', function(e) {
            var questionHtml =`
            <div class="col-sm-12">
            <h4>Fråga ${questionCounter+1}</h4>
            </div>
            <div class="form-group col-md-12">
            <label for="name">Question</label>
            <input required="" type="text" class="form-control" name="question[]" placeholder="Question" value="">
            </div>
            <div class="form-group col-md-12">
            <label for="name">Image</label>
            <input type="file" name="image[]" accept="image/*">
            </div>
            <div class="form-group  col-md-12">
            <label for="name">Message</label>
            <textarea class="form-control" name="message[]" rows="5"></textarea>
            </div>
            <div class="form-group col-md-11 col-lg-offset-1">
            <h5>Alternativ</h5>
            <div id="options" class="row">
            <div class="option-con">
            <div class="col-lg-10">
            <input class="form-control" type="text" name="option[]" value="">
            </div>
            <div class="col-lg-2">
            <div class="toggle btn btn-default off" data-toggle="toggle" style="width: 69px; height: 29px;">
            <input type="checkbox" name="is_right[]" class="toggleswitch">
            <div class="toggle-group">
            <label class="btn btn-primary toggle-on">On</label>
            <label class="btn btn-default active toggle-off">Off</label>
            <span class="toggle-handle btn btn-default"></span>
            </div>
            </div>
            <label for="name">Rätt svar </label><br><br>
            </div>
            </div>
            </div>
            <button class="btn" id="add-option">Nytt alternativ</button>
            </div>

            <div class="col-sm-12">
            <br>
            </div>
        `;
            e.preventDefault();
            $('#questions').append(questionHtml);
            questionCounter++;
        });
    </script>
@stop