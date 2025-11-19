// Community page functionality
document.addEventListener('DOMContentLoaded', function() {
  // Dropdown menu functionality
  const userMenuButton = document.getElementById('userMenuButton');
  const userMenuDropdown = document.getElementById('userMenuDropdown');

  if (userMenuButton && userMenuDropdown) {
    userMenuButton.addEventListener('click', (e) => {
      e.stopPropagation();
      userMenuDropdown.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!userMenuButton.contains(e.target) && !userMenuDropdown.contains(e.target)) {
        userMenuDropdown.classList.add('hidden');
      }
    });
  }

  // Post functionality (only if user is logged in)
  const postBtn = document.getElementById("postBtn");
  const textarea = document.getElementById("postTextarea");
  const postsContainer = document.getElementById("postsContainer");

  if (postBtn && textarea && postsContainer) {
    postBtn.addEventListener("click", () => {
      const text = textarea.value.trim();
      if (text === "") {
        alert("Please write something before posting 💕");
        return;
      }

      // Create new post element
      const post = document.createElement("div");
      post.className = "bg-white rounded-lg shadow-md p-6 mb-6 post-animation";
      
      // Get current user name (this would be passed from PHP)
      const userName = postBtn.getAttribute('data-user-name') || 'Community Member';
      
      post.innerHTML = `
        <div class="flex items-center space-x-3 mb-4">
          <img src="https://cdn-icons-png.flaticon.com/512/4140/4140047.png" 
               class="w-12 h-12 rounded-full" alt="user">
          <div>
            <h5 class="font-semibold text-gray-800">${userName}</h5>
            <small class="text-gray-500">Just now · Community</small>
          </div>
        </div>
        <p class="text-gray-700 mb-4">${text}</p>
        <div class="flex space-x-6 text-sm">
          <button class="text-pink-600 hover:text-pink-700 like-btn">❤️ Like</button>
          <button class="text-pink-600 hover:text-pink-700">💬 Comment</button>
          <button class="text-pink-600 hover:text-pink-700">🔁 Share</button>
        </div>
      `;
      
      // Add to feed
      postsContainer.prepend(post);
      textarea.value = "";
      
      // Add like functionality to new post
      const likeBtn = post.querySelector('.like-btn');
      addLikeFunctionality(likeBtn);
    });
  }

  // Add like functionality to all existing like buttons
  document.querySelectorAll('.like-btn').forEach(btn => {
    addLikeFunctionality(btn);
  });

  function addLikeFunctionality(button) {
    if (!button) return;
    
    button.addEventListener('click', function() {
      const isLiked = this.classList.contains('liked');
      if (isLiked) {
        this.innerHTML = `
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
          </svg>
          <span>Like</span>
        `;
        this.classList.remove('liked', 'text-red-600');
        this.classList.add('text-pink-600');
      } else {
        this.innerHTML = `
          <svg class="w-4 h-4" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
          </svg>
          <span>Liked</span>
        `;
        this.classList.add('liked', 'text-red-600');
        this.classList.remove('text-pink-600');
      }
    });
  }

  // Search functionality
  const searchInput = document.querySelector('input[placeholder*="Search"]');
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      const posts = document.querySelectorAll('#postsContainer > div');
      
      posts.forEach(post => {
        const text = post.textContent.toLowerCase();
        if (text.includes(searchTerm) || searchTerm === '') {
          post.style.display = 'block';
        } else {
          post.style.display = 'none';
        }
      });
    });
  }
});
