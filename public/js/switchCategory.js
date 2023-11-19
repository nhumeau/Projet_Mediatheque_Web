function onChangeRadiosCategory() {
    document.location.href=`/catalogue/${document.querySelector('input[name="radios-categories"]:checked').value}`;
}