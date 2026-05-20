

    $(function () {
          $('#contact-form').validate({
            rules: {
              name: {
                required: true,
              },
              email: {
                required: true,
                email: true,
              },
              phone: {
                required: true,
                maxlength: 11,
                minlength: 11,
                number: true
              },          
              message: {
                required: true,
              },              
              grecaptcha: {
                required: true,
              },
              
            },
            messages: {
              name: {
                required: "Please enter a Your Name",
              },          
              email: {
                required: "Please enter a email address",
                email: "Please enter a valid email address"
              },
              phone: {
                required: "Please enter a valid phone number",
              },
              message: {
                required: "Please enter your message",
              },              
              grecaptcha: {
                required: "Google recaptcha is required",
              },
              
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
              error.addClass('invalid-feedback');
              element.closest('.form-clt').append(error);
            },
            highlight: function (element, errorClass, validClass) {
              $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
              $(element).removeClass('is-invalid');
            }
          });
  });
      $(function () {
          $('#connectionrequest').validate({
            rules: {
              name: {
                required: true,
              },
              package_id: {
                required: true,
              },
              phone: {
                required: true,
                maxlength: 11,
                minlength: 11,
                number: true
              },          
              district: {
                required: true,
              },
              upazila: {
                required: true,
              },
                            
              address: {
                required: true,
              },
              
            },
            messages: {
              name: {
                required: "Please enter a Your Name",
              },          
              package_id: {
                required: "Please select a package",
              },
              phone: {
                required: "Please enter a valid phone number",
              },              
              district: {
                required: "Please select your District",
              },
              upazila: {
                required: "Please select your Upazila",
              },
              
              address: {
                required: "Please enter your address",
              },
              
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
              error.addClass('invalid-feedback');
              element.closest('.form-clt').append(error);
            },
            highlight: function (element, errorClass, validClass) {
              $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
              $(element).removeClass('is-invalid');
            }
          });
  });

  $(function () {

    $('#apply-form').validate({
      rules: {
          first_name: {
              required: true,
          },
          last_name: {
              required: true,
          },
          
          email: {
              required: true,
              email: true,
          },
          phone: {
              required: true,
              maxlength: 11,
              minlength: 11,
          },          
          cover_letter: {
              required: true,
          },           
          cv: {
              required: true,
          },
      },
      messages: {
          first_name: {
              required: "Please enter First Name",
          },
          last_name: {
              required: "Please enter Last Name",
          },
          email: {
              required: "Please enter a email address",
              email: "Please enter a valid email address"
          },
          phone: {
              required: "Please enter phone number",
          },
          cover_letter: {
              required: "Please write a cover letter",
          },        
          cv: {
              required: "Please upload cv",
          },
        
      },
      errorElement: 'span',
      errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-clt').append(error);
      },
      highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
      }
    });
  });


    $(function () {

    $('#orderForm').validate({
      rules: {
          name: {
              required: true,
          },

          email: {
              required: true,
              email: true,
          },
          phone: {
              required: true,
              maxlength: 11,
              minlength: 11,
          },          
          district: {
              required: true,
          },           
          upazila: {
              required: true,
          },
          address: {
              required: true,
          },
          delivery_charge: {
              required: true,
          },
                    
          payment_method: {
              required: true,
          },
          
          
      },
      messages: {
        name: {
              required: "Please enter Your Name",
          },
          email: {
              required: "Please enter a email address",
              email: "Please enter a valid email address"
          },
          phone: {
              required: "Please enter phone number",
          },
          district: {
              required: "Please select district",
          },        
          upazila: {
              required: "Please select upazila",
          },
          address: {
              required: "Please confirm your address",
          },
          delivery_charge: {
              required: "Please confirm your address",
          },
          payment_method: {
              required: "Please confirm your address",
          },
          
          
        
      },
      errorElement: 'span',
      errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-clt').append(error);
      },
      highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
      }
    });
  });
  
  $(function () {
    $('#quotationForm').validate({
      rules: {
        name: {
          required: true,
        },
        email: {
          required: true,
          email: true,
        },
        phone: {
          required: true,
          maxlength: 11,
          minlength: 11,
          number: true
        },          
        quotation_for: {
          required: true,
        },              
        requirement: {
          required: true,
        },
        address: {
          required: true,
        },
        
      },
      messages: {
        name: {
          required: "Please enter a Your Name",
        },          
        email: {
          required: "Please enter a email address",
          email: "Please enter a valid email address"
        },
        phone: {
          required: "Please enter a valid phone number",
        },
        quotation_for: {
          required: "Please enter your perpose of use",
        },              
        requirement: {
          required: "Please enter your requirements",
        },
        address: {
          required: "Please enter address",
        },
        
      },
      errorElement: 'span',
      errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-one__control').append(error);
      },
      highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
      }
    });
});

$(function () {
  $('#phone-login').validate({
    rules: {
      phone: {
        required: true,
        minlength: 11,
        maxlength: 11,
        digits: true,  // Ensures only numbers
        normalizer: function(value) {
          return $.trim(value); // Removes whitespace
        },
        pattern: /^(013|014|015|016|017|018|019)\d{8}$/
      }
    },
    messages: {
      phone: {
        required: "Please enter your phone number",
        minlength: "Phone number must be exactly 11 digits",
        maxlength: "Phone number must be exactly 11 digits",
        pattern: "Please enter a valid Bangladeshi mobile number"
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-clt').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
});


$(function () {

  $('#selfcate-login').validate({
    rules: {
      user_name: {
          required: true,
        },
      password :{
        required: true,
      }  
    },
    messages: {
      user_name: {
        required: "Please enter username",
      },
      password:{
        required: "Please enter valid password",
      }  
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-clt').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
});

