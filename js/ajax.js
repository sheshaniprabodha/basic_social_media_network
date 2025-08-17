// Register User
function registerUser(formData) {
  return $.ajax({
    url: "http://localhost:8000/php/register.php", // Ensure correct URL
    type: "POST",
    data: formData,
    dataType: "json",
  });
}

// Login User
function loginUser(formData) {
  return $.ajax({
    url: "http://localhost:8000/php/login.php", // Ensure correct URL
    type: "POST",
    data: formData,
    dataType: "json",
  });
}

// Create Post
function createPost(formData) {
  return $.ajax({
    url: "http://localhost:8000/php/create_post.php", // Ensure correct URL
    type: "POST",
    data: formData,
    dataType: "json",
  });
}

// Fetch Posts
function fetchPosts() {
  return $.ajax({
    url: "http://localhost:8000/php/fetch_posts.php", // Ensure correct URL
    type: "GET",
    dataType: "json",
  });
}

// Update Profile
function updateProfile(formData) {
  return $.ajax({
    url: "http://localhost:8000/php/update_profile.php", // Ensure correct URL
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    dataType: "json",
  });
}

// Fetch Profile Data
function fetchProfile() {
  return $.ajax({
    url: "http://localhost:8000/php/fetch_profile.php", // Ensure correct URL
    type: "GET",
    dataType: "json",
  });
}
