function validateForm() {
    if(document.myForm.fname.value == "" ) {
    alert( "Please provide your First Name!" );
     return false;
    }
    if(document.myForm.lname.value == "" ) {
    alert( "Please provide your Last Name!" );
     return false;
    }
    if(document.myForm.email.value == "" ) {
    alert( "Please provide your Email Address!" );
     return false;
    }
    if(document.myForm.mobile.value == "" ) {
    alert( "Please provide your Mobile Number!" );
     return false;
    }
    if(document.myForm.message.value == "" ) {
    alert( "Please provide your Message!" );
     return false;
    }
    return true;
}