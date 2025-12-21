const reloadButton = document.querySelector(".reload");

if (reloadButton){
    reloadButton.addEventListener("click", () =>{
        location.reload();
    });
}

// CREATE FORM
const formCreate = document.querySelector(".create-form");
if (formCreate) {
    formCreate.addEventListener("submit", (e) => {
        const CreateName = document.getElementById("CreateName");
        const CreateDescription = document.getElementById("CreateDescription");
        const CreateErrorName = document.getElementById("create-error");
        const CreateErrorDescription = document.getElementById("create-error2");

        let hasError = false;

        if (CreateName.value.trim() === "") {
            CreateName.style.border = "2px solid red";
            CreateErrorName.textContent = "Name cannot be empty";
            CreateErrorName.style.color = "red";
            hasError = true;
        } else {
            CreateName.style.border = "";
            CreateErrorName.textContent = "";
        }

        if (CreateDescription.value.trim() === "") {
            CreateDescription.style.border = "2px solid red";
            CreateErrorDescription.textContent = "Description cannot be empty";
            CreateErrorDescription.style.color = "red";
            hasError = true;
        } else {
            CreateDescription.style.border = "";
            CreateErrorDescription.textContent = "";
        }

        if (hasError) e.preventDefault(); // stop form submission
    });
}

// UPDATE FORM
const formUpdate = document.querySelector(".update-form");
if (formUpdate) {
    formUpdate.addEventListener("submit", (e) => {
        const compName = document.getElementById("name");
        const compInfo = document.getElementById("description");
        const UpdateErrorName = document.getElementById("update-error");
        const UpdateErrorDescription = document.getElementById("update-error2");

        let hasError = false;

        if (compName.value.trim() === "") {
            compName.style.border = "2px solid red";
            UpdateErrorName.textContent = "Name cannot be empty";
            UpdateErrorName.style.color = "red";
            hasError = true;
        } else {
            compName.style.border = "";
            UpdateErrorName.textContent = "";
        }

        if (compInfo.value.trim() === "") {
            compInfo.style.border = "2px solid red";
            UpdateErrorDescription.textContent = "Description cannot be empty";
            UpdateErrorDescription.style.color = "red";
            hasError = true;
        } else {
            compInfo.style.border = "";
            UpdateErrorDescription.textContent = "";
        }

        if (hasError) e.preventDefault(); // stop form submission
    });
}
