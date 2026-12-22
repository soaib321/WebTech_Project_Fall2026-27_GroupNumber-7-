function validateSearch()
{
    let search = document.getElementById("q");
    search.setCustomValidity("");

    // An empty search lists all accounts. Spaces alone are accidental.
    if (search.value != "" && search.value.trim() == "")
    {
        search.setCustomValidity("Enter a search term or clear the field to list all accounts.");
    }
}
