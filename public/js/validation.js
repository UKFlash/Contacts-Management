var style = document.createElement('style');
style.type = 'text/css';
style.innerHTML = `
    .error {
        border-color: red;
    }
    .error-message {
        color: red;
        margin-bottom: 1em;
        font-size:0.875rem;
        line-height:1.25rem;
    }
`;
document.head.appendChild(style);

function useScript(src, callback) {
    var script = document.createElement('script');
    script.src = src;
    script.async = true;
    script.onload = callback;
    document.head.appendChild(script);
}

// Load bouncer.min.js dynamically
useScript('/js/bouncer.min.js', function () {
    $('form[data-validate]').each(function () {
        var form = this;
        var selector = 'form[data-validate][id="' + form.id + '"]';

        // if no ID, generate one dynamically
        if (!form.id) {
            form.id = 'form-' + Math.random().toString(36).substr(2, 9);
            selector = '#' + form.id;
        }

        var bouncer = new Bouncer(selector, {
            disableSubmit: true,
            emitEvents: true,
            messageTarget: 'data-bouncer-target',
            customValidations: {
                visibleRequired: function (field) {
                    if (field.hasAttribute('data-required') && field.dataset.required != 'false' && !field.classList.contains('note-codable')) {
                        
                        if(field.hasAttribute('data-dropzonehidden')){
                            return (() => {
                                const fieldId = field.id || '';
                                const visibleFieldId = fieldId.replace('_hidden', '');
                                const visibleField = document.getElementById(visibleFieldId);

                                return visibleField && visibleField.offsetParent !== null &&
                                    (field.value.trim() === '' || field.value.trim() === '[]');
                            })();
                        }
                        else{
                            return field.offsetParent !== null && field.value.trim() === '';
                        }
                    }
                    return false;
                },
                input_phone: function (field) {
                    if (field.hasAttribute('data-input_phone')) {
                        // Skip validation if the field is hidden
                        if (field.offsetParent === null) return false;
                        
                        var iti = $(field).data('iti');
                        if (!iti) return true; // safety fallback
                        if (field.hasAttribute('data-required') && field.dataset.required != 'false') {
                            return iti.getNumber() === '' || !iti.isValidNumber();
                        } else {
                            return field.value.trim() !== '' && !iti.isValidNumber();
                        }
                    }
                    return false;
                },
                valueMismatch: function (field) {
                    var selector = field.getAttribute('data-bouncer-match');
                    if (!selector) return false;
                    var otherField = field.form.querySelector(selector);
                    if (!otherField) return false;
                    return otherField.value !== field.value;
                },
                validInputMinLength: function (field) {
                    if (!field.hasAttribute('data-min_length') || field.offsetParent === null) return false;

                    var value = field.value.trim();
                    var minLength = parseInt(field.getAttribute('data-min_length'), 10);

                    // Skip validation if field is empty (let `required` handle that)
                    if (value === '') return false;

                    // Return true if length is less than minLength
                    return value.length < minLength;
                },
                validInputMaxLength: function (field) {
                    if (!field.hasAttribute('data-max_length') || field.offsetParent === null) return false;

                    var value = field.value.trim();
                    var maxLength = parseInt(field.getAttribute('data-max_length'), 10);

                    // Skip validation if field is empty (let `required` handle that)
                    if (value === '') return false;

                    // Return true if length is more than maxLength
                    return value.length > maxLength;
                },
                validInputMinWords: function (field) {
                    // Only run if attribute exists
                    if (!field.hasAttribute('data-min_words') || field.offsetParent === null) return false;

                    var value = field.value.trim();
                    var minWords = parseInt(field.getAttribute('data-min_words'), 10);

                    // Let `required` handle empty fields
                    if (value === '') return false;

                    // Count words: split by whitespace, filter out empty strings
                    var wordCount = value.split(/\s+/).filter(function(word) {
                        return word.length > 0;
                    }).length;

                    return wordCount < minWords;
                },
                validNumber: function (field) {
                    if (!field.hasAttribute('data-valid_number')) return false;

                    var value = field.value.trim();

                    // don't flag empty values here — use `required` on the field if you want emptiness to be invalid
                    if (value === '') return false;

                    // match only integers (one or more digits)
                    var regex = /^[0-9]+$/;

                    return !regex.test(value);
                },
                validInputEmail: function (field) {
                    if (!field.hasAttribute('data-valid_email') || field.offsetParent === null) return false;
                    
                    var value = field.value.trim();

                    if (value === '') return false;

                    var emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)+$/;

                    return !emailRegex.test(value);
                },
                emailTaken: function (field) {
                    if (!field.hasAttribute('data-register_email')) return false;
                    let stored = localStorage.getItem('taken_email');
                    let val = field.value.trim();

                    // If stored email matches current → FAIL validation
                    return stored && stored === val ? true : false;
                },
                strongPassword: function (field) {
                    // Run only if the input type is password
                    if ((field.type == 'password' || field.name == 'password') && !field.hasAttribute('data-remove_strong_pass')){
                        if (!field.value) return false;
    
                        // Regex: at least 1 uppercase, 1 lowercase, 1 number, 1 special char, min 8 chars
                        var pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?`~]).{8,}$/;
                        return !pattern.test(field.value); // return true if invalid
                    } else {
                        return false;
                    }
                },
            },
            messages: {
                missingValue: {
                    checkbox: 'This field is required.',
                    radio: 'Please select a value.',
                    select: 'Please select a value.',
                    'select-multiple': 'Please select at least one value.',
                    default: 'Please fill out this field.'
                },
                patternMismatch: {
                    email: 'Please enter a valid email.',
                    url: 'Please enter a URL.',
                    number: 'Please enter a number',
                    color: 'Please match the following format: #rrggbb',
                    date: 'Please use the YYYY-MM-DD format',
                    time: 'Please use the 24-hour time format. Ex. 23:00',
                    month: 'Please use the YYYY-MM format',
                    default: 'Please match the requested format.'
                },
                outOfRange: {
                    over: 'Please select a value that is no more than {max}.',
                    under: 'Please select a value that is no less than {min}.'
                },
                wrongLength: {
                    over: 'Please shorten this text to no more than {maxLength} characters. You are currently using {length} characters.',
                    under: 'Please lengthen this text to {minLength} characters or more. You are currently using {length} characters.'
                },
                visibleRequired: function (field) {
                    return field.dataset.error || 'Please fill out this field.';
                },
                input_phone: function (field) {
                    return field.dataset.error || 'Please enter a valid phone number.';
                },
                valueMismatch: function (field) {
                    return field.dataset.bouncerMismatchMessage || 'Please make sure the fields match.';
                },
                strongPassword: function (field) {
                    return field.dataset.error || 'Password must be at least 8 characters, include uppercase, lowercase, number, and special character.';
                },
                emailTaken: function (field) {
                    return field.dataset.error || 'The e-mail has already been taken.';
                },
                validInputMinLength: function (field) {
                    return field.dataset.min_length_error || field.dataset.error || `Minimum ${field.dataset.min_length} characters required.`;
                },
                validInputMaxLength: function (field) {
                    return field.dataset.max_length_error || field.dataset.error || `Maximum ${field.dataset.max_length} characters required.`;
                },
                validInputMinWords: function (field) {
                    return field.dataset.min_words_error || field.dataset.error || `Minimum ${field.dataset.min_words} words required.`;
                },
                validNumber: function (field) {
                    return field.dataset.error || 'Numeric value only.';
                },
                validFullName: function (field) {
                    return field.dataset.error || 'Please enter proper name.';
                },
                validInputEmail: function (field) {
                    return field.dataset.error || 'Please enter a valid email.';
                }
            }
        });

        $(document).on('change', 'select.select2', function () {
            const field = this;

            if (!$(field).val()) return;

            let $select = $(field).parent();

            $select.find('.error-message').remove();
            $select.find('.select2-container--error').removeClass('select2-container--error');
        });

        document.addEventListener('bouncerRemoveError', function (event) {
            var field = event.target;
            // console.log('remove error field', field);
            var $pas_toggle = $(field).nextAll('.pas_toggle');
            var $parent = $(field).parent();

            if (field.classList.contains('note-codable')) {
                $(field).parent().parent().next('.error-message').remove();
            }
            if ($pas_toggle.length > 0) {
                var $nextError = $parent.next('.error-message');
                if ($nextError.length) {
                    $nextError.remove();
                }

                // Restore the parent's original margin-bottom
                $parent.css('margin-bottom', '');
            }

            if (field.type === 'radio' && field.name === 'lived_any_other') {
                $(field).closest('.inline-flex').removeClass('border-red-500').addClass('border-gray-200');
            }
        });

       document.addEventListener('bouncerShowError', function (event) {
            var field = event.target;
            var $errors = $(field).nextAll('.error-message');
            var $pas_toggle = $(field).nextAll('.pas_toggle');

            if ($errors.length > 1) {
                $errors.not(':first').remove(); // keep only the top-most
            }
            
            if ($pas_toggle.length > 0) {
                var $parent = $(field).parent();
                var $error = $(field).nextAll('.error-message').first();
                $parent.css('margin-bottom', '0');

                if ($error.length) {
                    $error.detach().insertAfter($parent);
                }
            }

            // For SELECT2 fields
            if ($(field).hasClass('select2')) {
                let $select2 = $(field).next('.select2');

                $select2.addClass('select2-container--error');

                let errorDiv = document.getElementById("bouncer-error_" + field.id);
                if (errorDiv) {
                    let $error = $(field).nextAll('.error-message').first();
                    if ($error.length) {
                        $error.detach().appendTo(errorDiv);
                    }
                }
                return;
            }

            // For radio group fields
            if ($(field).hasClass('sr-only')) {
                let $radio = $(field).parent().parent().parent().parent().parent();

                $radio.parent().find('.error-message').remove();
                $radio.append('<div class="error-message">Please fill out this field.</div>');

                return;
            }
        }, false);


        $(this).data('bouncer_validation', bouncer);
        $.fn.checkValidation = function () {
            var bouncer = this.data('bouncer_validation');
            if (!bouncer) return true;

            // Pass the actual DOM node
            return bouncer.validateAll(this[0]);
        };

        // Scroll to first error on invalid form
        $(form).on('bouncerFormInvalid', function (e) {
            var firstError = e.originalEvent.detail.errors[0];
            if (firstError) {
                $('html, body').animate({
                    scrollTop: $(firstError).offset().top - 20
                }, 400);
            }
        });

        // Success handler
        $(form).on('bouncerFormValid', function (e) {
            if(!e.target.hasAttribute('data-disable_submit')){
                e.target.submit();
            }
        });
    });
});

// LIVE VALIDATION for match + strongPassword + requiredIfOneFilled
$(document).on('input', '[data-bouncer-match], [data-bouncer-validate="strongPassword"], [data-required_if_one_filled]', function () {
    var form = this.form;
    if (!form) return;

    var bouncer = $(form).data('bouncer_validation');
    if (!bouncer) return;

    // Validate this field live
    bouncer.validate(this);

    // If this field is a target for other matching fields (matching by ID)
    if (this.id) {
        var matchingFields = form.querySelectorAll('[data-bouncer-match="#' + this.id + '"]');
        matchingFields.forEach(function (f) {
            // Only validate matching field if it's NOT empty to avoid premature "required" error
            if (f.value.trim() !== '') {
                bouncer.validate(f);
            }
        });
    }
});

$(document).on('focus', '[name="email"]', function () {
    let field = this;
    let value = field.value.trim();

    // Detect server error message near field
    let $errors = $(field).nextAll('.error-message');
    $errors.each((i, error) => {
        if ($(error).html().trim() === 'The email has already been taken.') {

            // Store for future checks
            localStorage.setItem('taken_email', value);

            // Remove old message so Bouncer can display its own
            $(error).html('');
        }
    });

    // Force Bouncer to revalidate THIS field only
    $(field.form).data('bouncer_validation').validate(field);
});