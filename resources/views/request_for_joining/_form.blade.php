{{-- Joining request form, used by the admin page and the public page.
     Needs: $states and $plans (id => name), $planDetails (id => amount, days) --}}
@php
    $groups = [
        ['Company', 'Who is joining.', [
            ['company_name', 'Company name', 'col-lg-8', ['maxlength' => 255, 'placeholder' => 'Enter company name']],
            ['GST', 'GST number', 'col-lg-4', ['maxlength' => 15, 'placeholder' => '24ABCDE1234F1Z5', 'required' => false]],
            ['contact_person_name', 'Contact person', 'col-lg-4 col-md-6', ['maxlength' => 100, 'placeholder' => 'Enter full name']],
            ['mobile', 'Mobile number', 'col-lg-4 col-md-6', ['maxlength' => 10, 'minlength' => 10, 'inputmode' => 'numeric', 'digits' => true, 'placeholder' => '10 digit number']],
            ['email', 'Email', 'col-lg-4 col-md-6', ['type' => 'email', 'maxlength' => 100, 'placeholder' => 'name@company.com']],
        ]],
        ['Address', 'Used on invoices and quotations.', [
            ['Address', 'Address', 'col-12', ['type' => 'textarea', 'placeholder' => 'Building, street and area']],
            ['state_id', 'State', 'col-lg-4 col-md-6', ['options' => $states, 'placeholder' => 'Select state']],
            ['city', 'City', 'col-lg-4 col-md-6', ['maxlength' => 20, 'placeholder' => 'Enter city']],
            ['pincode', 'Pincode', 'col-lg-4 col-md-6', ['maxlength' => 6, 'minlength' => 6, 'inputmode' => 'numeric', 'digits' => true, 'placeholder' => '6 digit pincode']],
        ]],
        ['Plan', 'Choosing a plan fills in the amount, days and end date.', [
            ['plan_id', 'Plan', 'col-lg-4 col-md-6', ['options' => $plans, 'placeholder' => 'Select plan']],
            ['plan_amount', 'Plan amount (₹)', 'col-lg-4 col-md-6', ['maxlength' => 100, 'placeholder' => 'Enter amount']],
            ['plan_days', 'Plan days', 'col-lg-4 col-md-6', ['type' => 'number', 'placeholder' => 'Enter days']],
            ['subscription_start_date', 'Start date', 'col-lg-4 col-md-6', ['type' => 'date', 'value' => date('Y-m-d')]],
            ['subscription_end_date', 'End date', 'col-lg-4 col-md-6', ['type' => 'date', 'readonly' => true]],
        ]],
    ];
@endphp

<form action="{{ route('request_for_joining_store') }}" method="POST" id="joiningForm">
    @csrf
    @foreach ($groups as [$heading, $hint, $fields])
        <fieldset class="sx-fieldset">
            <legend>{{ $heading }}<small>{{ $hint }}</small></legend>
            <div class="row g-3">
                @foreach ($fields as [$name, $label, $width, $o])
                    @php
                        $required = $o['required'] ?? true;
                        $type = $o['type'] ?? 'text';
                        $value = old($name, $o['value'] ?? '');
                        $class = 'form-control' . ($errors->has($name) ? ' is-invalid' : '');
                    @endphp
                    <div class="{{ $width }}">
                        <label for="{{ $name }}">{{ $label }} @if ($required)<span class="text-danger" aria-hidden="true">*</span>@else<small>(optional)</small>@endif</label>
                        @if (isset($o['options']))
                            <select name="{{ $name }}" id="{{ $name }}" class="{{ $class }}" required>
                                <option value="">{{ $o['placeholder'] }}</option>
                                @foreach ($o['options'] as $id => $text)
                                    <option value="{{ $id }}" @selected((string) $value === (string) $id)>{{ $text }}</option>
                                @endforeach
                            </select>
                        @elseif ($type === 'textarea')
                            <textarea name="{{ $name }}" id="{{ $name }}" class="{{ $class }}" rows="2" placeholder="{{ $o['placeholder'] }}" required>{{ $value }}</textarea>
                        @else
                            <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" class="{{ $class }}" value="{{ $value }}"
                                placeholder="{{ $o['placeholder'] ?? '' }}" autocomplete="off" @required($required) @readonly($o['readonly'] ?? false)
                                @foreach (['maxlength', 'minlength', 'inputmode'] as $attribute) @isset($o[$attribute]) {{ $attribute }}="{{ $o[$attribute] }}" @endisset @endforeach
                                @isset($o['digits']) data-digits @endisset>
                        @endif
                        @if ($name === 'GST')
                            <small id="gstError" class="text-danger d-none">This GST number is not in the right format.</small>
                        @endif
                        @error($name)
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                @endforeach
            </div>
        </fieldset>
    @endforeach

    <div class="sx-form-actions">
        <button type="reset" class="btn btn-secondary">Clear</button>
        <button type="submit" class="btn btn-primary">{{ $submitLabel ?? 'Send request' }}</button>
    </div>
</form>

<script>
    (function () {
        var form = document.getElementById('joiningForm');
        var plans = @json($planDetails);
        var field = function (name) { return form.elements[name]; };

        function setEndDate() {
            var start = new Date(field('subscription_start_date').value);
            var days = parseInt(field('plan_days').value, 10);
            var end = '';
            if (!isNaN(start) && days > 0) {
                start.setUTCDate(start.getUTCDate() + days);
                end = start.toISOString().slice(0, 10);
            }
            field('subscription_end_date').value = end;
        }

        field('plan_id').addEventListener('change', function () {
            var plan = plans[this.value] || { amount: '', days: '' };
            field('plan_amount').value = plan.amount;
            field('plan_days').value = plan.days;
            setEndDate();
        });
        field('subscription_start_date').addEventListener('change', setEndDate);
        field('plan_days').addEventListener('input', setEndDate);
        form.addEventListener('reset', function () { setTimeout(setEndDate); });

        form.querySelectorAll('[data-digits]').forEach(function (input) {
            input.addEventListener('input', function () { this.value = this.value.replace(/\D/g, ''); });
        });
        field('GST').addEventListener('input', function () {
            this.value = this.value.toUpperCase();
            var valid = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/.test(this.value);
            document.getElementById('gstError').classList.toggle('d-none', this.value.length < 15 || valid);
        });
        setEndDate();
    })();
</script>
