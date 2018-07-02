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
                            <div class="form-group  col-md-12">
                                <label for="name">Språk</label>
                                <select class="form-control select2 select2-hidden-accessible" name="question_id" tabindex="-1" aria-hidden="true">
                                    @foreach($languages as $language)
                                        <option value="{{ $language->id }}">{{ $language->language }}</option>
                                    @endforeach
                                </select>
                                
                            </div>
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
                            <div class="question" data-question-id="0">
                                <div class="col-sm-12">
                                    <h4>Fråga 1</h4>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="name">Question</label>
                                    <input required="" type="text" class="form-control question-input" name="question[]" placeholder="Question" value="">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="name">Image</label>
                                    <input class="image-input" type="file" name="image[]" accept="image/*">
                                </div>
                                <div class="form-group  col-md-12">
                                    <label for="name">Message</label>
                                    <textarea class="form-control message-input" name="message[]" rows="5"></textarea>
                                </div>
                                <div class="form-group col-md-11">
                                    <h5>Alternativ</h5>
                                    <div class="options" data-id="0" class="row">
                                        <div class="option" data-option-id="0">
                                            <div class="col-lg-9">
                                                <input class="form-control option-input" type="text" name="option[]" value="">
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="toggle btn btn-default off" data-toggle="toggle" style="width: 69px; height: 29px;">
                                                    <input type="checkbox" name="correct" class="toggleswitch correct">
                                                    <div class="toggle-group">
                                                        <label class="btn btn-primary toggle-on">On</label>
                                                        <label class="btn btn-default active toggle-off">Off</label>
                                                        <span class="toggle-handle btn btn-default"></span>
                                                    </div>
                                                </div>
                                                <label for="name">Rätt svar </label><br><br>
                                            </div>
                                            <div class="col-lg-1">
                                                <button class="btn btn-danger remove-option" data-option-id="0">Ta bort</button>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="btn add-option" data-id="0">Nytt alternativ</button>
                                    <br>
                                </div>
                                <div class="col-lg-12">
                                    <button class="btn btn-danger remove-question" data-question-id="0">Ta bort fråga</button>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body">
	                        <div class="col-sm-12">
	                        	<button class="btn" id="add-question">Ny fråga</button>
	                        	<hr>
	                        </div>
						</div>

                        <div class="panel-footer">
                            <button id="submit-form" class="btn btn-primary save">{{ __('voyager::generic.save') }}</button>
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
        $('document').ready(function () {
            $('.toggleswitch').bootstrapToggle();
            $('[data-toggle="tooltip"]').tooltip();
        });
        $(document).on('click', '.toggle', function(e) {
            e.preventDefault();
            if( $(this).hasClass('off')) {
                $(this).removeClass('off');
            } else {
                $(this).addClass('off');
            }
        });
        // Add Question
        var optionCounter = 0;
        var questionCounter = 0;
        $('#add-question').click( function(e) {
            e.preventDefault();
            questionCounter++;
            optionCounter++;
            var html = `
            <div class="question" data-question-id="${questionCounter}">
                <div class="col-sm-12">
                    <h4>Fråga ${questionCounter + 1}</h4>
                </div>
                <div class="form-group col-md-12">
                    <label for="name">Question</label>
                    <input required="" type="text" class="form-control question-input" name="question[]" placeholder="Question" value="">
                </div>
                <div class="form-group col-md-12">
                    <label for="name">Image</label>
                    <input class="image-input" type="file" name="image[]" accept="image/*">
                </div>
                <div class="form-group  col-md-12">
                    <label for="name">Message</label>
                    <textarea class="form-control message-input" name="message[]" rows="5"></textarea>
                </div>
                <div class="form-group col-md-11">
                    <h5>Alternativ</h5>
                    <div class="options" data-id="${questionCounter}" class="row">
                        <div class="option" data-option-id="${optionCounter}">
                            <div class="col-lg-9">
                                <input class="form-control option-input" type="text" name="option[]" value="">
                            </div>
                            <div class="col-lg-2">
                                <div class="toggle btn btn-default off" data-toggle="toggle" style="width: 69px; height: 29px;">
                                    <input type="checkbox" name="correct" class="toggleswitch correct">
                                    <div class="toggle-group">
                                        <label class="btn btn-primary toggle-on">On</label>
                                        <label class="btn btn-default active toggle-off">Off</label>
                                        <span class="toggle-handle btn btn-default"></span>
                                    </div>
                                </div>
                                <label for="name">Rätt svar </label><br><br>
                            </div>
                            <div class="col-lg-1">
                                <button class="btn btn-danger remove-option" data-option-id="${optionCounter}">Ta bort</button>
                            </div>
                        </div>
                    </div>
                    <button class="btn add-option" data-id="${questionCounter}">Nytt alternativ</button>
                    
                    <div class="col-lg-12">
                        <button class="btn btn-danger remove-question" data-question-id="${questionCounter}">Ta bort fråga</button>
                        <hr>
                        <br>
                    </div>
                </div>
            </div>`;
            $('#questions').append(html);
        });

        // Remove question
        $(document).on('click', '.remove-question', function(e) {
            e.preventDefault();
            var id = $(this).data('question-id');
            $('.question[data-question-id="'+id+'"]').remove();
        });
        /* Code */

        // Add Option
        $(document).on('click', '.add-option', function(e) {
        //$('.add-option').click( function(e) {
            e.preventDefault();
            
            optionCounter++;
            var html = `
            <div class="option" data-option-id="${optionCounter}">
                <div class="col-lg-9">
                    <input class="form-control option-input" type="text" name="option[]" value="">
                </div>
                <div class="col-lg-2">
                    <div class="toggle btn btn-default off" data-toggle="toggle" style="width: 69px; height: 29px;">
                        <input type="checkbox" name="correct" class="toggleswitch correct">
                        <div class="toggle-group">
                            <label class="btn btn-primary toggle-on">On</label>
                            <label class="btn btn-default active toggle-off">Off</label>
                            <span class="toggle-handle btn btn-default"></span>
                        </div>
                    </div>
                    <label for="name">Rätt svar </label><br><br>
                </div>
                <div class="col-lg-1">
                    <button class="btn btn-danger remove-option" data-option-id="${optionCounter}">Ta bort</button>
                </div>
            </div>`;

            var id = $(this).data('id');

            $('.options').each( function(i, obj) {
                if( $(obj).data('id') == id ) {
                    $(obj).append(html);
                }
            });
        });

        // Remove option
        $(document).on('click', '.remove-option', function(e) {
            e.preventDefault();
            var id = $(this).data('option-id');
            $('.option[data-option-id="'+id+'"]').remove();
        });

        // Submitting Form
        var quiz = {
            title: '',
            slug: '',
            time: '',
            questions: []
        };
        $('#submit-form').click(function(e) {
            e.preventDefault();

            quiz.title = $('input[name="title"]').val();
            quiz.slug = $('input[name="slug"]').val();
            quiz.time = $('input[name="time"]').val();

            quiz.questions = [];
            var questions = $('.question');
            questions.each( function(i, obj) {
                var question = {
                    question: $(obj).find('.question-input').val(),
                    image: 'temp',//$(obj).find('.image-input').val(),
                    message: $(obj).find('.message-input').val(),
                    options: []
                }

                var options = $(obj).find('.option');
                options.each( function(i, obj) {
                    var option = {
                        option: $(obj).find('.option-input').val(),
                        correct: $(obj).find('.correct').prop('checked')
                    }
                    question.options.push(option);
                });

                quiz.questions.push(question);
            });

            var json = JSON.stringify(quiz);
            quiz.questions = JSON.stringify(quiz.questions);
            console.log(json);
            $.ajax({
                url: "/admin/teoritest",
                method: "POST",
                data: quiz
            }).done(function(response) {
                console.log('sucess');
                console.log(response);
            });
            //
        });
    </script>
@stop