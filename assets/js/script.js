// function ValidatePassword(){
//     let passwrd1 = document.getElementById("Pass1")
//     let passwrd2 = document.getElementById("Pass2")
//     let msgArea = document.getElementById("psswdNotMatch") 


//     if (passwrd1.value.length > 0 && passwrd1.value.length < 8){
//         msgArea.classList.add("alert", "alert-danger", "mt-3", "text-center")
//         msgArea.innerHTML = "Password must be at least 8 characters!"
//         passwrd1.classList.add("input-error")
//         passwrd2.classList.add("input-error")
//         return false
//     }
//     if(passwrd1.value != passwrd2.value){
//         msgArea.classList.add("alert", "alert-danger", "mt-3", "text-center")
//         // msgArea.innerHTML = "Passwords Are Not Matching!"
//         passwrd1.classList.add("input-error")
//         passwrd2.classList.add("input-error")
//         return false
//     }

//     msgArea.classList.remove("alert", "alert-danger", "mt-3", "text-center")
//     msgArea.innerHTML = ""
//     passwrd1.classList.remove("input-error")
//     passwrd2.classList.remove("input-error")
//     return true
// }

function togglePassword(){

    let EyeIcon = document.getElementById("EyeIcon")
    let pass = document.getElementById("Pass1");

    if(pass.type === "password"){
        pass.type = "text";
        EyeIcon.classList.replace("fa-eye", "fa-eye-slash")
    } else {
        pass.type = "password";
        EyeIcon.classList.replace("fa-eye-slash", "fa-eye")
    }
}

function liveCheckMatch(){
    
    let passwrd1 = document.getElementById("Pass1")
    let passwrd2 = document.getElementById("Pass2")

    passwrd1.classList.remove("input-error", "input-success")
    passwrd2.classList.remove("input-error", "input-success") // Cleans class list after each letter entered then it checks the status with if conds below

    if(passwrd1.value === "" || passwrd2.value === ""){
        return;
    }

    if (passwrd1.value != passwrd2.value){
    passwrd1.classList.add("input-error")
    passwrd2.classList.add("input-error")
    return false
    }else{
        passwrd1.classList.add("input-success")
        passwrd2.classList.add("input-success")
        return true
    }
}

function checkStrength(){

    let password = document.getElementById("Pass1").value;
    let text = document.getElementById("strengthText");

    let strong = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;
    let medium = /^(?=.*[a-zA-Z])(?=.*\d).{6,}$/;

    if(strong.test(password)){
        text.innerHTML = "Strong Password";
        text.style.color = "rgba(17, 209, 0, 0.8)";
        text.style.fontSize = "13px"
        return true
    }
    else if(medium.test(password)){
        text.innerHTML = "Medium Password";
        text.style.color = "rgba(228, 205, 0, 0.8)";
        text.style.fontSize = "13px"
        return true
    }
    else{
        text.innerHTML = "Weak Password";
        text.style.color = "rgba(255, 110, 99, 0.8)";
        text.style.fontSize = "13px"
        return false
    }
}
