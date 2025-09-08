function makeList(id, data, clear = true) {
    let html = '';
    if (clear) {
        $('#' + id).html('');
    }
    data.forEach((element) => {
        html += `<option value="${element}">${element}</option>`;
    });
    $('#' + id).append(html);
}

$(document).ready(async() => {

    let provinces = getProvinces();
    makeList('province', provinces, false);
});

$('#province').change(async() => {
    let district = getDistrict($('#province').val());
    makeList('district', district);
    let subDistrict = getSubDistrict(
        $('#province').val(),
        $('#district').val()
    );
    let zipcode = getZipcode($('#province').val(), $('#district').val());
    makeList('subdistrict', subDistrict);
    makeList('zipcode', zipcode);
    $('#district').prop('disabled', false);
    $('#subdistrict').prop('disabled', false);
    $('#zipcode').prop('disabled', false);
});

$('#district').change(async() => {
    let subDistrict = getSubDistrict(
        $('#province').val(),
        $('#district').val()
    );
    let zipcode = getZipcode($('#province').val(), $('#district').val());
    makeList('zipcode', zipcode);
    makeList('subdistrict', subDistrict);
});