@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Membership Paid</div>

                    <div class="card-body">
                        <form id="paid-status-form" method="POST" action="{{ route('membership.paid.post') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="card">Card Number</label>
                                        <input type="text" class="form-control" id="card" name="card" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary" id="btnSubmit">Submit</button>
                                </div>
                            </div>
                        </form>
                        <p id="paid-status" class="mt-3 mb-0" role="status" aria-live="polite"></p>
                        <p id="paid-status-error" class="mt-3 mb-0 text-danger" role="alert"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(function () {
            $('#paid-status-form').on('submit', function (event) {
                event.preventDefault();

                const $form = $(this);
                const $button = $('#btnSubmit');
                $('#paid-status').text('');
                $('#paid-status-error').text('');
                $button.prop('disabled', true);

                $.ajax({
                    url: $form.attr('action'),
                    method: 'POST',
                    data: $form.serialize(),
                    dataType: 'json'
                }).done(function (response) {
                    const status = response.is_paid_up ? 'Paid' : 'Not Paid';
                    const paidDate = response.paid_at
                        ? String(response.paid_at).substring(0, 10)
                        : 'no recorded date';

                    $('#paid-status').text(status + ' as of ' + paidDate);
                }).fail(function (xhr) {
                    const validationErrors = xhr.responseJSON && xhr.responseJSON.errors;
                    const cardErrors = validationErrors && validationErrors.card;
                    const message = cardErrors
                        ? cardErrors[0]
                        : 'Unable to check membership status. Please try again.';

                    $('#paid-status-error').text(message);
                }).always(function () {
                    $button.prop('disabled', false);
                });
            });
        });
    </script>
@endsection
