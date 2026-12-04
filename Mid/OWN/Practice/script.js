function collect_data(){
    let Name = validatedName();
    let Age = validatedAge();
    let Gender = validatedGender();
    let Dept = validatedDept();

    return false;
}

function validatedName(){
    let pName = document.getElementById('PatientName').value;
    let nError = document.getElementById('nameError');

    if(pName==""){
        nError.innerHTML = "*Please, enter your name.";
    }
    else if(pName.length<5){
        nError.innerHTML = "*Name is not long enough";
    }
    else{
        nError.innerHTML = "*Name is valid";
    }

    return false;
}

function validatedAge(){
    let pAge = document.getElementById('PatientAge').value;
    let aError = document.getElementById('ageError');

    if(pAge == ""){
        aError.innerHTML = "*Please, enter your age.";
    }
    else if(pAge<=0 || pAge>=100){
        aError.innerHTML = "*Age should be between 1-99!";
    }
    else{
        aError.innerHTML = "*Patient's age is " + pAge;
    }
    return false;
}

function validatedGender(){
    let pGenders = document.querySelectorAll('input[type="radio"]');
    let gError = document.getElementById('genderError');
    let selectGender = "";

    for(let i=0; i<pGenders.length; i++){
        if(pGenders[i].checked){
            selectGender = pGenders[i].value;
            break;
        }
    }

    if(selectGender==""){
        gError.innerHTML = "*Select your gender.";
    }
    else{
        gError.innerHTML = "*Selected gender: " + selectGender;
    }

    return false;
}

function validatedDept(){
    let pDepts = document.querySelectorAll('input[type="checkbox"]');
    let pError = document.getElementById('deptError');
    let selectedDepts = [];

    for(let i=0; i<pDepts.length ; i++){
        if(pDepts[i].checked){
            selectedDepts.push(pDepts[i].value);
        }
    }

    if(selectedDepts.length === 0         ){
        pError.innerHTML = "*Department is not selected.";
    }
    else{
        pError.innerHTML = "*Selected departments: " + selectedDepts.join( ", " );
    }
    return false;
}