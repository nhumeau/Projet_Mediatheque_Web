var checkboxes = document.getElementsByName('checkbox_categories');
var checkedCheckboxes = [];

function updateCheckedCheckboxes() {
    checkedCheckboxes.length = 0;
    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            checkedCheckboxes.push(checkbox.id);
        }
    });

    var divParent = document.getElementById("ressource_cards");
    var inputs = divParent.getElementsByTagName("a");

    if (checkedCheckboxes.length === 0) {
        document.getElementById('clear_filter').style.display = 'none';
        for (var i = inputs.length - 1; i >= 0; i--) {
                inputs[i].style.display = 'block';
        }
    } else {
        document.getElementById('clear_filter').style.display = 'inline-flex';
        for (var i = inputs.length - 1; i >= 0; i--) {
            if (!checkedCheckboxes.includes(inputs[i].id)) {
                inputs[i].style.display = 'none';
            }
            else {
                inputs[i].style.display = 'block';
            }
        }
    }
}

checkboxes.forEach(checkbox => {
    checkbox.addEventListener('change', updateCheckedCheckboxes);
});

document.getElementById('clear_filter').addEventListener('click', e => {
    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            checkbox.checked = false;
        }
    });
    updateCheckedCheckboxes();
});