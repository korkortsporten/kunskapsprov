@extends('voyager::master')

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@stop

@section('page_title', __('voyager::generic.'.(!is_null($dataTypeContent->getKey()) ? 'edit' : 'add')).' '.$dataType->display_name_singular)

@section('page_header')
    <h1 class="page-title">
        <i class="{{ $dataType->icon }}"></i>
        {{ __('voyager::generic.'.(!is_null($dataTypeContent->getKey()) ? 'edit' : 'add')).' '.$dataType->display_name_singular }}
    </h1>
    @include('voyager::multilingual.language-selector')
@stop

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
                            @if(isset($quizId))
                                <input type="hidden" name="quiz-id" value="{{ $quizId }}">
                            @endif
                            <div class="form-group  col-sm-12">
                                <label for="name">Tid (Minuter)</label>
                                <input type="number" class="form-control" name="time" step="any" placeholder="Tid (Minuter)" value="{{ isset($time) ? $time : '' }}">
                            </div>
                            <div class="col-sm-12 form-group">
                                <label for="name">Standard frågebild om ingen annan anges</label>
                                @if(isset($image))
                                    <img src="{{ '/storage/questions/'.$image }}" style="max-width:200px; height:auto; clear:both; display:block; padding:2px; border:1px solid #ddd; margin-bottom:10px;">
                                    <div class="btn btn-small btn-danger remove-quiz-image" data-image-id="{{ $quizId }}">Ta bort bild</div>
                                @endif
                                <input type="file" name="image" accept="image/*">
                            </div>
                            <!-- Questions -->
                            <div class="col-lg-12">
                                <div class="questions">
                                    @if(isset($questions))
                                    @foreach($questions as $i => $question)
                                        <div class="question-con">
                                            <br><hr><br>
                                            <h2>Fråga <span class="question-number">{{ $i + 1 }}</span></h2>
                                            <input type="hidden" name="question_id" value="{{ $question->id }}">
                                            <div class="form-group">
                                                <label for="">Fråga</label>
                                                <input type="text" class="form-control question" name="question" placeholder="Fråga" value="{{ $question->question }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="">Bild</label>
                                                @if($question->image)
                                                <img src="{{ '/storage/questions/'.$question->image }}" style="max-width:200px; height:auto; clear:both; display:block; padding:2px; border:1px solid #ddd; margin-bottom:10px;">
                                                <div class="btn btn-small btn-danger remove-image" data-image-id="{{ $question->id }}">Ta bort bild</div>
                                                @endif
                                                <input class="image" data-id="{{ $i }}" type="file" name="question_image" accept="image/*">
                                            </div>
                                            <div class="form-group">
                                                <label for="message">Förklaring</label>
                                                <textarea class="richTextBox form-control message" name="message" id="message{{ $i }}" rows="3">{{ $question->message }}</textarea>
                                            </div>
                                            <!-- Options -->
                                            <div class="row">
                                                <div class="col-lg-11 col-lg-offset-1 col-md-11 col-md-offset-1 col-sm-11 col-sm-offset-1">
                                                    <h3>Svarsalternativ</h3>
                                                    <div class="options">
                                                        @foreach($question->options as $j => $option)
                                                            <div class="row option-con">
                                                                <input type="hidden" name="option_id" value="{{ $option->id }}">
                                                                <div class="form-group col-lg-10 col-md-10 col-sm-10 col-xs-10">
                                                                    <label for="">Svarsalternativ</label>
                                                                    <input required type="text" class="form-control option" name="option" placeholder="Fråga" value="{{ $option->option }}">
                                                                </div>
                                                                <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                                                    <br>
                                                                    <input type="checkbox" name="correct" class="toggleswitch correct" {{ $option->correct ? 'checked' : '' }}>
                                                                    <span style="margin-left: 10px;" data-id="{{ $option->id }}" class="btn btn-danger remove-option"><span class="icon voyager-trash"></span></span>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <span class="btn btn-primary add-option">Nytt alternativ</span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12">
                                                    <span data-id="{{ $question->id }}" class="btn btn-danger remove-question">Ta bort fråga</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @endif
                                </div>
                                <div style="border-top: 1px solid #eee; padding-top: 10px;"><span class="btn btn-primary add-question">Lägg till fråga</span></div>
                            </div>
                        </div><!-- panel-body -->

                        <div class="panel-footer">
                            <button type="submit" class="btn btn-primary submit-form">Spara</button><br>
                            <div class="clearfix loading-con uploading">
                                <div class="loading">
                                    <i class="voyager-helm"></i>
                                </div>
                                <div class="loading-message">
                                    <p>Sparar teoritest. Detta kan ta lång tid beroende på hur många bilder som laddas upp</p>
                                </div>
                            </div>
                            <div class="message-box alert alert-danger">
                                <p>Verkar inte som du har fyllt i alla fält</p>
                            </div>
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
    <style>
        .error {
            border: 2px solid #FA2A00 !important;
        }
        .error:focus {
            border: 2px solid #FA2A00 !important;
        }
        .message-box {
            display: none;
        }
        .voyager-helm {
            font-size: 50px;
            line-height: 50px;
            display: block;
            height: 50px;
        }
        .loading-message {
            float: left;
            width: 100%;
        }
        .loading-con {
            display: none;
            width: 100%;
        }
        .loading {
            display: block;
            float: left;
            animation-name: spin !important;
            animation-duration: 5000ms !important;
            animation-iteration-count: infinite !important;
            animation-timing-function: linear !important; 
        }
        @keyframes spin {
            from {
                transform:rotate(0deg);
            }
            to {
                transform:rotate(360deg);
            }
        }
    </style>
@stop

@section('javascript')
    <script>
        function tinymceStart() {
            tinymce.init({
                menubar: false,
                selector:'textarea.richTextBox',
                skin: 'voyager',
                min_height: 150,
                resize: 'vertical',
                plugins: 'link, image, code, youtube, giphy, table, textcolor, lists',
                extended_valid_elements : 'input[id|name|value|type|class|style|required|placeholder|autocomplete|onclick]',
                file_browser_callback: function(field_name, url, type, win) {
                    if(type =='image'){
                        $('#upload_file').trigger('click');
                    }
                },
                toolbar: 'styleselect bold italic underline | forecolor backcolor | alignleft aligncenter alignright | bullist numlist outdent indent | link image table youtube giphy | code',
                convert_urls: false,
                image_caption: true,
                image_title: true,
                init_instance_callback: function (editor) {
                    if (typeof tinymce_init_callback !== "undefined") {
                        tinymce_init_callback(editor);
                    }
                    editor.on('Change', function (e) {
                        $('#'+e.target.id).closest('.question-con').trigger('change');
                  });
                }
            });
        }
        tinymceStart();

    </script>
    <script>

        var questionCounter = {{ isset($questions) ? $questions->count() : 0 }};
        var questions = [];
        var removeQuestions = [];
        var removeOptions = [];
        var newQuestionCounter = 0;
        var defaultImage = {
            image: '',
            imageExtension: ''
        };

        // Remove Quiz image
        $('.remove-quiz-image').click( function() {
            var imageId = $(this).data('image-id');
            var button = this;
            $.ajax({
                url: '{{ route('destroy.quiz.image') }}',
                method: 'POST',
                data: {id: imageId},
            }).done(function(response) {
                console.log('sucess');
                console.log($(button).prev());
                $(button).prev().remove();
                $(button).remove();
                console.log(response);
            }).fail( function(err) {
                console.log('error');
                alert('Kunde inta ta bort bild');
            });
        });

        // Remove Question image
        $('.remove-image').click( function() {
            var imageId = $(this).data('image-id');
            var button = this;
            $.ajax({
                url: '{{ route('destroy.quiz.question.image') }}',
                method: 'POST',
                data: {id: imageId},
            }).done(function(response) {
                console.log('sucess');
                console.log($(button).prev());
                $(button).prev().remove();
                $(button).remove();
                console.log(response);
            }).fail( function(err) {
                console.log('error');
                alert('Kunde inta ta bort bild');
            });
        });

        // Default Image
        $('input[name="image"]').change( function() {
            var file = $(this)[0].files[0];
            prepareImage(file, function(image) {
                defaultImage.image = image.result;
                defaultImage.imageExtension = image.fileExtension;
            });
        });
        
        function questionNumber() {
            $('.question-number').each( function(i) {
                $(this).html(i+1);
            });
        }

        // Remove question
        $('.questions').on('click', '.remove-question', function(e) {

            var result = confirm("Är du säker på att du vill ta bort frågan?");
            if (!result) {
                return;
            }

            var id = $(this).data('id');
            if(id) {
                removeQuestions.push(id);
            }
            console.log(removeQuestions);

            // Find option to remove
            var questionCon = $(this).closest('.question-con');
            var questionId = questionCon.find('input[name="question_id"]').val();
            questionCon.remove();

            // Remove
            for(var i = 0; i < questions.length; i++) {
                if(questions[i].id == questionId) {
                    if(Number.isInteger(questions[i].id)) {
                        questions.splice(i, 1);
                        console.log(questions);
                        return;
                    }
                    console.log(questions[i].id + ' : ' + questionId);
                    var id = questions[i].id;
                    expr = /new/;
                    if(id.match(expr)) {
                        questions.splice(i, 1);
                        console.log(questions);
                        return;
                    }
                    return;
                }
            }
            console.log(questions);
            questionNumber();
        });

        // Add question
        $('.panel-body').on('click', '.add-question', function(e) {
            var optionHtml = `
                <div class="question-con">
                    <br><hr><br>
                    <h2>Fråga <span class="question-number"></span></h2>
                    <input type="hidden" name="question_id" value="new${newQuestionCounter}">
                    <div class="form-group">
                        <label for="">Fråga</label>
                        <input type="text" class="form-control question" name="question" placeholder="Fråga" value="">
                    </div>
                    <div class="form-group">
                        <label for="">Bild</label>
                        <input class="image" data-id="new${newQuestionCounter}" type="file" name="question_image" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label for="message">Förklaring</label>
                        <textarea class="richTextBox form-control message" name="message" id="message${questionCounter}" rows="3"></textarea>
                    </div>

                    <!-- Options -->
                    <div class="row">
                        <div class="col-lg-11 col-lg-offset-1">
                            <h3>Svarsalternativ</h3>
                            <div class="options">
                                
                            </div>
                            <span class="btn btn-primary add-option">Nytt alternativ</span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <span class="btn btn-danger remove-question">Ta bort fråga</span>
                        </div>
                    </div>
                </div>
            `;
            questionCounter++;
            console.log($(this).parent().prev());
            $(this).parent().prev().append(optionHtml);
            newQuestionCounter++;
            questionNumber();
            tinymceStart();
            //tinymce.EditorManager.execCommand('mceAddEditor', true, "textarea.richTextBox");
        });

        // Remove Option
        $('.questions').on('click', '.remove-option', function(e) {
            // Find option to remove
            var id = $(this).data('id');
            if(id) {
                removeOptions.push(id);
            }
            console.log(removeOptions);
            var optionCon = $(this).closest('.option-con');
            var questionCon = optionCon.closest('.question-con');
            optionCon.remove();
            update(questionCon);
        });

        // Add Option
        $('.questions').on('click', '.add-option', function(e) {
            var optionHtml = `
                <div class="row option-con">
                    <input type="hidden" name="option_id">
                    <div class="form-group col-lg-10 col-md-10 col-sm-10 col-xs-10">
                        <label for="">Svarsalternativ</label>
                        <input id="asd" required type="text" class="form-control option" name="option" placeholder="Fråga" value="">
                    </div>
                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <br>
                        <input type="checkbox" name="correct" class="toggleswitch correct new-correct">
                        <span style="margin-left: 10px;" class="btn btn-danger remove-option"><span class="icon voyager-trash"></span></span>
                    </div>
                </div>
            `;
            // Find option to remove
            $(this).prev().append(optionHtml);
            $(".new-correct").bootstrapToggle();
        });

        $('.questions').on('change', '.question-con', function() {
            update(this);
        });

        function prepareImage(file, _callback) {
            if(!file) {
                _callback(false);
                return;
            }
            var file = file;
            var reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = function(image) {
                var a = {
                    fileExtension: file.name.split('.').pop(),
                    result: image.target.result
                };
                _callback(a);
            };
        }

        function update(element/* question-con */) {
            
            var messageId = $(element).find('textarea').attr('id');
            // Gather data
            var file = $(element).find('.image')[0].files[0];
            prepareImage(file, function(image) {
                var questionId = $(element).find('input[name="question_id"]').val();
                expr = /new/;
                if(questionId.match(expr)) {
                    questionId = $(element).find('input[name="question_id"]').val();
                } else {
                    questionId = parseInt(questionId);
                }
                
                if(image) {
                    var data = {
                        action: 'add',
                        id: questionId,
                        question: $(element).find('.question').val(),
                        image: image.result,
                        imageExtension: image.fileExtension,
                        message: tinymce.get(messageId).getContent(),
                        options: []
                    };
                } else {
                    var data = {
                        action: 'add',
                        id: questionId,
                        question: $(element).find('.question').val(),
                        image: undefined,
                        imageExtension: undefined,
                        message: tinymce.get(messageId).getContent(),
                        options: []
                    };
                }

                $(element).find('.option-con').each(function(i) {
                    var id = parseInt($(this).find('input[name="option_id"]').val());
                    var option = {
                        id: id ? id : undefined,
                        option: $(this).find('.option').val(),
                        correct: $(this).find('.correct').is(':checked')
                    };
                    data.options.push(option);
                });

                // If already stored
                for(var i = 0; i < questions.length; i++) {
                    if(questions[i].id == data.id) {
                        questions[i] = data;
                        console.log(questions);
                        return;
                    }
                }

                questions.push(data);
                console.log(questions);
            });
        }

        var slugValid = false;
        function validateSlug(value) {
            slugValid = 'validating';
            var quizId = $('input[name="quiz-id"]').val();
            console.log(quizId);
            var slugData = { id: quizId, slug: value };
            var regex = /^[a-z0-9]+(?:-[a-z0-9]+)*$/;

            if(!regex.test(value)) {
                return false;
            }

            if(!quizId) {
                slugValid = true;
                return true;
            }

            $.ajax({
                url: '{{ route('destroy.validate.slug') }}',
                method: 'POST',
                data: slugData
            }).done(function(response) {
                slugValid = true;
            }).fail( function(err) {
                slugValid = false;
            });
            return true;
        }

        function required(value) {
            var value = value.replace(/\s/g,'');
            if(value) {
                return true;
            }
            return false;
        }

        function validate() {
            // Remove invalid
            $('.error').each( function(i) {
                $(this).removeClass('error');
            });
            $('.message-box').hide();

            var valid = true;
            // Quiz Values
            var title = $('input[name="title"]').val()
            var slug = $('input[name="slug"]').val()
            var language_id = $('select[name="language_id"]').val()
            if(!required(title)){
                valid = false;
                $('input[name="title"]').addClass('error');
            }
            

            if(!validateSlug(slug)){
                valid = false;
                $('input[name="slug"]').addClass('error');
            }
            if(!required(language_id)){
                valid = false;
                $('select[name="language_id"]').next().find('.select2-selection').addClass('error');
            }

            // Questions
            $('.question').each( function(i) {
                if(!required($(this).val())){
                    valid = false;
                    $(this).addClass('error');
                }
            });

            // Options
            $('.option').each( function(i) {
                if(!required($(this).val())){
                    valid = false;
                    $(this).addClass('error');
                }
            });

            return valid;
        }

        $('.submit-form').click( function(e) {
            e.preventDefault();

            if(!validate()) {
                $('.message-box').show();
                return;
            }

            var method = 'POST';
            if($('input[name="_method"]').val()) {
                var method = $('input[name="_method"]').val();
            }

            var type_slug = "{{ $dataType->slug }}";
            var data = {
                defaultImage: defaultImage,
                type_slug: type_slug,
                free: $('input[name="free"]').is(':checked'),
                visible: $('input[name="visible"]').is(':checked'),
                approved: $('input[name="approved"]').val(),
                title: $('input[name="title"]').val(),
                slug: $('input[name="slug"]').val(),
                time: $('input[name="time"]').val(),
                language: parseInt($('select[name="language_id"]').val()),
                questions: questions,
                removeQuestions: removeQuestions,
                removeOptions: removeOptions
            }

            $('.submit-form').prop('disabled',true);
            var submitInterval = setInterval( function() {
                if(slugValid === 'validating') {
                    return;
                }
                if(slugValid === true) {
                    submitForm(method, data);
                    clearInterval(submitInterval);
                } else {
                    $('.submit-form').prop('disabled',false);
                    $('input[name="slug"]').addClass('error');
                    $('.message-box').show();
                    clearInterval(submitInterval);
                }

                
            }, 100)
        });

        function submitForm(method, data) {

            $('.uploading').show();
            $.ajax({
                url: $('form.form-edit-add').attr('action'),
                method: method,
                data: data
            }).done(function(response) {
                console.log('sucess');
                console.log(response);
                newQuestions = [];
                $('.submit-form').prop('disabled',false);
                $('.uploading').hide();
                window.location.href = "/admin/teoritester/";
            }).fail( function(err) {
                $('.submit-form').prop('disabled',false);
                $('.uploading').hide();
                console.log('error');
                alert(err.status);
                console.log(err);
                newQuestions = [];
            });
        }

        // ***** OLD ***** //
        
        // var type_slug = "{{ $dataType->slug }}";

        // function prepareImageOld(element) {

        //     var file = element.files[0];
        //     var reader = new FileReader();
        //     reader.readAsDataURL(file);
        //     reader.onload = function(image) {
        //         var fileExtension = file.name.split('.').pop();
        //         var result = image.target.result;
        //         imageArray.splice($(element).data('id'), 0, {result: result, extension: fileExtension});
        //     };
        // }

        // function getInput(_callback) {

        //     var quiz = {
        //         type_slug: type_slug,
        //         free: $('input[name="free"]').is(':checked'),
        //         visible: $('input[name="visible"]').is(':checked'),
        //         approved: $('input[name="approved"]').val(),
        //         title: $('input[name="title"]').val(),
        //         slug: $('input[name="slug"]').val(),
        //         time: $('input[name="time"]').val(),
        //         language: parseInt($('select[name="language_id"]').val()),
        //         questions: []
        //     }
            
        //     $('.question-con').each( function(i) {
        //         var question = {};
        //         var id = $(this).find('input[name="question_id"]').val();
        //         expr = /new/;
        //         if(id.match(expr)) {
        //             question.id = undefined;
        //         } else {
        //             question.id = parseInt(id);
        //         }
        //         //question.id = parseInt($(this).find('input[name="question_id"]').val());
        //         question.options = [];
        //         question.question = $(this).find('.question').val();
        //         question.message = $(this).find('.message').val();

        //         // Add image if exists
        //         if(imageArray[i]) {
        //             question.image = imageArray[i].result;
        //             question.imageExtension = imageArray[i].extension;
        //         }

        //         // Options
        //         $(this).find('.option-con').each( function(j) {
        //             var option = {};
        //             option.id = parseInt($(this).find('input[name="option_id"]').val());
        //             option.option = $(this).find('.option').val();
        //             option.correct = $(this).find('.correct').is(':checked');
        //             question.options.push(option);
        //         });
        //         quiz.questions.push(question);
        //     });
        //     _callback(quiz);
        // }
        
        // $('.submit').click( function(e) {
        //     e.preventDefault();

        //     if($('input[name="_method"]')) {
        //         var method = $('input[name="_method"]').val();
        //     } else {
        //         var method = 'POST';
        //     }

        //     getInput( function(data) {
        //         $.ajax({
        //             url: $('form.form-edit-add').attr('action'),
        //             method: method,
        //             data: data//getInput(),
        //         }).done(function(response) {
        //             console.log('sucess');
        //             console.log(response);
        //         }).fail( function(err) {
        //             console.log('error');
        //             console.log(err.status);
        //             console.log(err);
        //         });
        //     });
        // });
    </script>
    <script>
        var params = {}
        var $image

        $('document').ready(function () {
            $('.toggleswitch').bootstrapToggle();

            //Init datepicker for date fields if data-datepicker attribute defined
            //or if browser does not handle date inputs
            $('.form-group input[type=date]').each(function (idx, elt) {
                if (elt.type != 'date' || elt.hasAttribute('data-datepicker')) {
                    elt.type = 'text';
                    $(elt).datetimepicker($(elt).data('datepicker'));
                }
            });

            @if ($isModelTranslatable)
                $('.side-body').multilingual({"editing": true});
            @endif

            $('.side-body input[data-slug-origin]').each(function(i, el) {
                $(el).slugify();
            });

            $('.form-group').on('click', '.remove-multi-image', function (e) {
                e.preventDefault();
                $image = $(this).siblings('img');

                params = {
                    slug:   '{{ $dataType->slug }}',
                    image:  $image.data('image'),
                    id:     $image.data('id'),
                    field:  $image.parent().data('field-name'),
                    _token: '{{ csrf_token() }}'
                }

                $('.confirm_delete_name').text($image.data('image'));
                $('#confirm_delete_modal').modal('show');
            });

            $('#confirm_delete').on('click', function(){
                $.post('{{ route('voyager.media.remove') }}', params, function (response) {
                    if ( response
                        && response.data
                        && response.data.status
                        && response.data.status == 200 ) {

                        toastr.success(response.data.message);
                        $image.parent().fadeOut(300, function() { $(this).remove(); })
                    } else {
                        toastr.error("Error removing image.");
                    }
                });

                $('#confirm_delete_modal').modal('hide');
            });
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@stop
