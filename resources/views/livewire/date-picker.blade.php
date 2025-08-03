<div>
    <div class="form-group">
        <label for="calendar_type">{{ __('calendar.calendar_type') }}</label>
        <select wire:model="calendarType" class="form-control" id="calendar_type">
            <option value="gregorian">{{ __('calendar.gregorian') }}</option>
            <option value="shamsi">{{ __('calendar.shamsi') }}</option>
        </select>
    </div>

    <div class="form-group" id="gregorian_input" style="{{ $calendarType == 'gregorian' ? '' : 'display: none;' }}">
        <label for="gregorian_date">{{ __('calendar.gregorian_date') }}</label>
        <input type="date" id="gregorian_date" class="form-control" wire:model="gregorianDate">
    </div>

    <div class="form-group" id="shamsi_input" style="{{ $calendarType == 'shamsi' ? '' : 'display: none;' }}">
        <label for="shamsi_date">{{ __('calendar.shamsi_date') }}</label>
        <input type="text" id="shamsi_date" class="form-control">
    </div>

    @push('scripts')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/pikaday/css/pikaday.css">
    <script src="https://cdn.jsdelivr.net/npm/pikaday/pikaday.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jalaali-js/dist/jalaali.js"></script>
    <script>
        document.addEventListener('livewire:load', function () {
            const calendarType = document.getElementById('calendar_type');
            const gregorianInput = document.getElementById('gregorian_input');
            const shamsiInput = document.getElementById('shamsi_input');
            const shamsiDateInput = document.getElementById('shamsi_date');

            // Afghan Shamsi month names
            const afghanMonths = [
                'Hamal', 'Sawr', 'Jawza', 'Saratan', 'Asad', 'Sunbula',
                'Mizan', 'Aqrab', 'Qaws', 'Jadi', 'Dalw', 'Hut'
            ];

            // Override jalaali-js month names
            if (window.jalaali) {
                window.jalaali.i18n = {
                    months: afghanMonths,
                    weekdays: ['Yak', 'Du', 'Sih', 'Chahar', 'Panj', 'Juma', 'Shamba'],
                    weekdaysShort: ['Y', 'D', 'S', 'C', 'P', 'J', 'S'],
                };
            }

            let shamsiPicker;

            function initShamsiPicker() {
                if (shamsiPicker) {
                    shamsiPicker.destroy();
                }
                shamsiPicker = new Pikaday({
                    field: shamsiDateInput,
                    i18n: window.jalaali.i18n,
                    isRTL: true,
                    yearRange: [1300, 1500],
                    toString(date, format) {
                        const j = jalaali.toJalaali(date);
                        return `${j.jy}/${j.jm}/${j.jd}`;
                    },
                    parse(dateString) {
                        const parts = dateString.split('/');
                        const j = { jy: parseInt(parts[0]), jm: parseInt(parts[1]), jd: parseInt(parts[2]) };
                        return jalaali.toGregorian(j.jy, j.jm, j.jd);
                    },
                    onSelect: function(date) {
                        const j = jalaali.toJalaali(date);
                        const shamsiDate = `${j.jy}/${j.jm}/${j.jd}`;
                        shamsiDateInput.value = shamsiDate;
                        @this.set('shamsiDate', shamsiDate);
                    }
                });
            }

            calendarType.addEventListener('change', () => {
                const selected = calendarType.value;
                if (selected === 'gregorian') {
                    gregorianInput.style.display = 'block';
                    shamsiInput.style.display = 'none';
                } else {
                    gregorianInput.style.display = 'none';
                    shamsiInput.style.display = 'block';
                    initShamsiPicker();
                }
            });

            if ('{{ $calendarType }}' === 'shamsi') {
                initShamsiPicker();
            }
        });
    </script>
    @endpush
</div>