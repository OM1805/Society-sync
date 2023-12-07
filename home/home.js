document.addEventListener("DOMContentLoaded", function () {
    const addComplaintBtn = document.getElementById("addComplaintBtn");
    const complaintList = document.getElementById("complaintList");

    addComplaintBtn.addEventListener("click", function () {
        const userComplaint = prompt("Enter your complaint:");
        if (userComplaint) {
            const complaintItem = document.createElement("li");
            complaintItem.textContent = "Your Complaint: " + userComplaint;
            complaintList.appendChild(complaintItem);
        }
    });
});
