@php
    $categoryMap = $categories->pluck('id', 'name');
    $ingredientMap = $allIngredients->pluck('id', 'name');
@endphp

<script>
    (function () {
        var categoryMap = @json($categoryMap);
        var ingredientMap = @json($ingredientMap);

        function norm(value) {
            return (value || '').trim().toLowerCase();
        }

        function findKey(map, value) {
            var target = norm(value);
            var result = null;

            Object.keys(map).forEach(function (key) {
                if (norm(key) === target) {
                    result = key;
                }
            });

            return result;
        }

        function addChip(input) {
            var value = input.value.trim();
            if (value === '') {
                return;
            }

            var block = input.closest('.filter-block');
            if (!block) {
                return;
            }

            var chips = block.querySelector('.filter-chips');
            var isCategory = block.getAttribute('data-type') === 'category';
            var nameAttr = isCategory ? 'categories[]' : 'ingredients[]';
            var map = isCategory ? categoryMap : ingredientMap;
            var target = norm(value);

            // If a chip with the same label already exists, just check it.
            var existing = null;
            chips.querySelectorAll('.filter-chip').forEach(function (label) {
                var span = label.querySelector('span');
                if (span && norm(span.textContent) === target) {
                    existing = label;
                }
            });

            if (existing) {
                var existingCheckbox = existing.querySelector('input');
                if (existingCheckbox) {
                    existingCheckbox.checked = true;
                }
                input.value = '';
                return;
            }

            // Otherwise create a new checked chip from the known options.
            var key = findKey(map, value);
            if (key === null) {
                return;
            }

            var label = document.createElement('label');
            label.className = 'filter-chip';

            var checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = nameAttr;
            checkbox.value = map[key];
            checkbox.checked = true;

            var span = document.createElement('span');
            span.textContent = key;

            label.appendChild(checkbox);
            label.appendChild(span);
            chips.appendChild(label);

            input.value = '';
        }

        document.querySelectorAll('.filter-block').forEach(function (block) {
            var input = block.querySelector('.filter-input-wrap input');
            if (!input) {
                return;
            }

            input.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    addChip(input);
                }
            });

            input.addEventListener('change', function () {
                addChip(input);
            });
        });
    })();
</script>