import './bootstrap';

window.showTab = function (tab) {
    const allRows = document.querySelectorAll(".inventory-row");

    allRows.forEach(row => {
        row.classList.add("hidden"); // sembunyikan semua

        if (tab === "All" || row.classList.contains(tab)) {
            row.classList.remove("hidden"); // tampilkan yang cocok
        }
    });
}

// Search item
window.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('inventory-search');

    if (!searchInput) return;

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            const filter = searchInput.value.toLowerCase();
            const rows = document.querySelectorAll('.inventory-row');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();

                if (text.includes(filter)) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        }
    });
});

// Edit data
// document.addEventListener('DOMContentLoaded', function () {
//         const form = document.querySelector('form');
//         const inputs = form.querySelectorAll('input');
//         const saveButton = document.getElementById('saveButton');

//         const initialData = {};
//         inputs.forEach(input => {
//             initialData[input.name] = input.value;
//         });

//         const checkChanges = () => {
//             let changed = false;

//             inputs.forEach(input => {
//                 if (input.value !== initialData[input.name]) {
//                     changed = true;
//                     input.classList.add('bg-blue-200'); 
//                 } else {
//                     input.classList.remove('bg-blue-200'); 
//                 }
//             });

//             saveButton.classList.toggle('hidden', !changed);
//         };

//         inputs.forEach(input => {
//             input.addEventListener('input', checkChanges);
//         });
//     }
// );
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input');
    const saveButton = document.getElementById('saveButton');

    const initialData = {};
    inputs.forEach(input => {
        initialData[input.name] = input.value;
    });

    const checkChanges = () => {
        let changed = false;

        inputs.forEach(input => {
            const isChanged = input.value !== initialData[input.name];
            if (isChanged) {
                changed = true;
                input.classList.add('bg-blue-200');
            } else {
                input.classList.remove('bg-blue-200');
            }
        });

        saveButton.classList.toggle('hidden', !changed);
    };

    inputs.forEach(input => {
        input.addEventListener('input', checkChanges);
    });

    form.addEventListener('submit', function (e) {
        let message = "These variables will be changed:\n";
        let hasChanges = false;

        inputs.forEach(input => {
            if (input.value !== initialData[input.name]) {
                hasChanges = true;
                const label = document.querySelector(`label[for="${input.id}"]`);
                const labelText = label ? label.textContent.trim() : input.name;
                message += `${labelText} : ${initialData[input.name]} -> ${input.value}\n`;
            }
        });

        message += "\nAre you sure about these changes?";

        if (!hasChanges || !confirm(message)) {
            e.preventDefault(); 
        }
    });
});

// Unit 
