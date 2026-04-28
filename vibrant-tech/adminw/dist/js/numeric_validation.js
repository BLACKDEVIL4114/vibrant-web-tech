<!-- textfield only numeric value put -->
function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : event.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}

<!-- textfield only numeric value with decimal put -->
function isNumberKeyy(evt)
{
  var charCode = (evt.which) ? evt.which : evt.keyCode;
   if(charCode==8 || charCode==13|| charCode==99|| charCode==118 || charCode==46)
     {    return true;  }
    if (charCode > 31 && (charCode < 48 || charCode > 57))
    {  return false; }
    return true;
}

<!-- child window close then refresh parent windows automaticaly -->
window.onunload = refreshParent;
        function refreshParent() {
            window.opener.location.reload();
        }