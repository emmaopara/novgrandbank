




function openProfile(){
    const poholder_dropdown = document.querySelector('.poholder_dropdown')
    poholder_dropdown.style.display = "block"
    profile_opener.style.display ="none"
    profile_closer.style.display = "inline"

}


function closeProfile(){
    const poholder_dropdown = document.querySelector('.poholder_dropdown')
    poholder_dropdown.style.display = "none"
    profile_opener.style.display = "inline"
    profile_closer.style.display = "none"
}


var loadFile = function(event){
    var com_upload = document.getElementById('com_upload');
    com_upload.src = URL.createObjectURL(event.target.files[0]);
}


// Toggle password, show and hide

function togglePwd(){
    var x = document.getElementById("pwd");
    
    if (x.type === "password") {
        x.type = "text";
    }
    else {
        x.type = "password";
    }
}


// Close Error Message Div and Success Message



function closeErrorMessage(){
    const errMsg = document.querySelector("#errorMsg");
    errMsg.style.display = "none";
}



function closeSuccessMessage(){
    const succMsg = document.querySelector("#successMsg");
    succMsg.style.display = "none";
}


// Mobile Menu show and off 


const mobileMenus = document.querySelector('#mobileMenus');

function showMobileMenu() {
    mobileMenus.style.left = 0;
}

function closeMobileMenu(){
    mobileMenus.style.left = '-100%';
}



