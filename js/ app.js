document.addEventListener("DOMContentLoaded", function () {

    const resumeUpload = document.getElementById("resumeUpload");
    const fileName = document.getElementById("fileName");

    if (resumeUpload && fileName) {
        resumeUpload.addEventListener("change", function () {
            if (this.files.length > 0) {
                fileName.textContent = "Selected File: " + this.files[0].name;
            } else {
                fileName.textContent = "";
            }
        });
    }

    const searchInput = document.querySelector('input[name="search"]');

    if (searchInput) {
        searchInput.addEventListener("keyup", function () {
            console.log("Searching:", this.value);
        });
    }

    const deleteButtons = document.querySelectorAll(".delete-btn");

    deleteButtons.forEach(button => {
        button.addEventListener("click", function (e) {
            const confirmDelete = confirm("Are you sure you want to delete this candidate?");
            
            if (!confirmDelete) {
                e.preventDefault();
            }
        });
    });

});