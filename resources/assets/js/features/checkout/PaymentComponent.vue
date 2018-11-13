<template>
    <div>
        <div class="form-group">
            <label for="">{{label}}</label>
            <div id="card-element" hidePostalCode="true">
                <!-- A Stripe Element will be inserted here. -->
            </div>
            <!-- Used to display form errors. -->
            <div id="card-errors" role="alert"></div>
        </div>
    </div>
</template>

<script>
    export default {
        props: {
            stripeKey: String,
            label: String
        },
        mounted() {
            this.setUp();
        },
        methods: {
            setUp() {
                let stripe = Stripe(this.stripeKey);
                let elements = stripe.elements();
                let style = {
                    base: {
                        color: '#32325d',
                        lineHeight: '18px',
                        fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                        fontSmoothing: 'antialiased',
                        fontSize: '16px',
                        '::placeholder': {
                            color: '#aab7c4'
                        }
                    },
                    invalid: {
                        color: '#fa755a',
                        iconColor: '#fa755a'
                    }
                };
                let options = {
                    hidePostalCode: true
                }
                let card = elements.create('card', {style: style, hidePostalCode: true});
                card.mount('#card-element');

                card.addEventListener('change', function(event) {
                    let displayError = document.getElementById('card-errors');
                    if (event.error) {
                        displayError.textContent = event.error.message;
                    } else {
                        displayError.textContent = '';
                    }
                });

                let form = document.getElementById('payment-form');
                form.addEventListener('submit', function(event) {
                    event.preventDefault();

                    // Disable the submit button to prevent repeated clicks
                    document.getElementById('complete-order').disabled = true;

                    stripe.createToken(card).then(function(result) {
                        if (result.error) {
                            // Inform the user if there was an error.
                            let errorElement = document.getElementById('card-errors');
                            errorElement.textContent = result.error.message;

                            // Enable the submit button
                            document.getElementById('complete-order').disabled = false;
                        } else {
                            // Send the token to your server.
                            stripeTokenHandler(result.token);
                        }
                    });
                });

                function stripeTokenHandler(token) {
                    // Insert the token ID into the form so it gets submitted to the server
                    var form = document.getElementById('payment-form');
                    var hiddenInput = document.createElement('input');
                    hiddenInput.setAttribute('type', 'hidden');
                    hiddenInput.setAttribute('name', 'stripeToken');
                    hiddenInput.setAttribute('value', token.id);
                    form.appendChild(hiddenInput);

                    // Submit the form
                    form.submit();
                }
            }
        },
        data() {
            return {
                
            }
        }
    }
</script>

<style lang="scss" scoped>
    
    @import "../../../sass/variables";

    #card-errors {
        color: $danger;
    }

    .StripeElement {
        background-color: white;
        padding: 9px 14px;
        border-radius: 4px;
        border: 2px solid $gray1;
    }

    .StripeElement--focus {
        border-color: $alt;
    }

    .StripeElement--invalid {
        border-color: $danger;
    }

    .StripeElement--webkit-autofill {
        background-color: #fefde5 !important;
    }

</style>