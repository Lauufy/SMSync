function showSection(id) { // for hiding and showing sections para hindi sya parang document na pahaba
    document.querySelectorAll(".page-section").forEach(s => s.style.display = "none");
    document.getElementById(id).style.display = "block";
}

function showForm() { // for hiding and showing the modal for adding new or updating student para maayos yung UI
    closeAll();
    document.getElementById("overlay").style.display = "block";
    document.getElementById("fstud").style.display = "block";
    document.getElementById("fteach").style.display = "block";
}

function editStudent(id, name, email, age, address) { // getting the data of the student to be edited and showing it in the modal for updating student para maayos yung UI
    closeAll();

    document.getElementById("overlay").style.display = "block";
    document.getElementById("updateForm").style.display = "block";

    document.getElementById("edit_name").value = name;
    document.getElementById("edit_email").value = email;
    document.getElementById("edit_age").value = age;
    document.getElementById("edit_address").value = address;

    document.getElementById("updateForm").action = "/student/" + id;
}

function closeAll() { // for closing or hiding all the  modal forms para maayos yung UI
    document.getElementById("overlay").style.display = "none";
    document.getElementById("fstud").style.display = "none";
    document.getElementById("updateForm").style.display = "none";
    document.getElementById("fteach").style.display = "none";
}

