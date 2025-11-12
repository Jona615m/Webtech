/*const deletebuttons = document.querySelectorAll(".button-1");

deletebuttons.forEach(button =>{
    button.addEventListener("click", () =>{
        const li = button.closest("li")
        if (li){
            const confirmed = confirm("Are you sure you want to delete this comp?");
            if (confirmed){
                li.remove();
            }
        }
    });
});*/

const reloadButton = document.querySelector(".reload");

if (reloadButton){
    reloadButton.addEventListener("click", () =>{
        location.reload();
    });
}

const form = document.querySelector(".create-form");

if (form) {
form.addEventListener("submit", (e) =>{
    let compId = document.getElementById("id");
    let compName = document.getElementById("name");
    let compInfo = document.getElementById("description");

    if (compId.value === "" || compName.value === "" || compInfo.value === "") {
        e.preventDefault();
        if (compId.value === ""){
            compId.style.border = "2px solid red"
        }
        if (compName.value === ""){
            compName.style.border = "2px solid red"
        }
        if (compInfo.value === ""){
            compInfo.style.border = "2px solid red"
        }
    }
});
}

