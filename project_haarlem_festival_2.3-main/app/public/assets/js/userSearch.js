// Submit search form when search bar is cleared to show all users

// Find the search input field on the page
const searchInput = document.querySelector('input[name="search"]');
const datalist = document.getElementById('userSuggestions');

// Listen for any change in the search input field
searchInput.addEventListener('input', function ()
{
    // check if the search input field is empty
    if (this.value === '')
    {
        // Submit the form to reload the page and show all users
        this.form.submit();
        return;
    }

    // Fetch suggestions from the UserApi based on the search query
    // encodeURIComponent prevents the URL from being broken by spaces or special characters
    fetch(`/api/users/search?search=${encodeURIComponent(this.value)}`)
        .then(response => response.json())
        .then(users => {
            // Clear old suggestions
            datalist.innerHTML = '';

            // Add new suggestions based on the API response
            users.forEach(user => {
                datalist.innerHTML += `<option value="${user.fullName}">`;
                datalist.innerHTML += `<option value="${user.email}">`;
            });
        });
});