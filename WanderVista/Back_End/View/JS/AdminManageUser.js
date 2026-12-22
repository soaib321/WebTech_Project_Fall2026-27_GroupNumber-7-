function confirmDelete()
{
    let button = document.getElementById("deleteButton");
    if (button.innerHTML == "Deleting...") return false;
    button.innerHTML = "Deleting...";
    return true;
}

function resetDelete()
{
    let button = document.getElementById("deleteButton");
    if (button) button.innerHTML = "Delete Account";
}
