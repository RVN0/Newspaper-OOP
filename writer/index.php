<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit();
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
  exit();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              green: '#355E3B',
              blue: '#6CCFF6',
              orange: '#FF8C42'
            }
          }
        }
      }
    }
  </script>
  <title>Writer Dashboard</title>
</head>
<body class="bg-gradient-to-b from-blue-50 to-white min-h-screen">
  <?php include 'includes/navbar.php'; ?>

  <main class="container mx-auto px-6 py-10 max-w-4xl">
    <h1 class="text-3xl md:text-4xl font-extrabold text-brand-green text-center mb-8">Welcome, <span class="text-green-600"><?php echo htmlspecialchars($_SESSION['username']); ?></span></h1>

    <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 mb-10">
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Submit an Article</h2>
      <div class="grid gap-4">
        <input type="text" name="title" placeholder="Article Title" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" required />
        <textarea name="description" placeholder="Write your article here..." class="w-full rounded-md border border-gray-300 px-4 py-2 h-32 focus:outline-none focus:ring-2 focus:ring-brand-blue" required></textarea>
        <div class="grid gap-2">
          <label class="text-sm font-medium text-gray-700">Article Image (Optional)</label>
          <input type="file" name="article_image" accept="image/*" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue">
          <p class="text-xs text-gray-500">Supported formats: JPEG, PNG, GIF, WebP. Max size: 5MB</p>
        </div>
        <button type="submit" name="insertArticleBtn" class="inline-block px-5 py-3 bg-brand-orange text-white font-semibold rounded-md hover:bg-orange-600 transition w-full">Submit</button>
      </div>
    </form>

    <?php $articles = $articleObj->getActiveArticles(); ?>
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <?php foreach ($articles as $article) { ?>
        <article class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
          <header class="mb-2">
            <h3 class="text-xl font-bold text-gray-900 mb-1"><?php echo htmlspecialchars($article['title']); ?></h3>
            <?php if ($article['is_admin'] == 1) { ?>
              <span class="inline-block bg-brand-blue text-white text-xs font-semibold px-2 py-1 rounded-full uppercase tracking-wide">Admin</span>
            <?php } ?>
            <p class="text-sm text-gray-600 mt-1">
              <strong><?php echo htmlspecialchars($article['username']); ?></strong> · 
              <time datetime="<?php echo htmlspecialchars($article['created_at']); ?>"><?php echo date('F j, Y', strtotime($article['created_at'])); ?></time>
            </p>
          </header>
          <?php if (!empty($article['image_path'])) { ?>
            <div class="mb-4">
              <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-full h-48 object-cover rounded-lg">
            </div>
          <?php } ?>
          <p class="text-gray-800 whitespace-pre-line text-sm"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
          
          <?php 
          // Check if user is not the author and hasn't already requested edit access
          $isAuthor = ($article['author_id'] == $_SESSION['user_id']);
          $hasRequested = $editRequestObj->hasRequestedEditAccess($article['article_id'], $_SESSION['user_id']);
          $hasEditAccess = $editRequestObj->hasEditAccess($article['article_id'], $_SESSION['user_id']);
          ?>
          
          <?php if (!$isAuthor && !$hasRequested && !$hasEditAccess) { ?>
            <div class="mt-4">
              <button class="requestEditBtn inline-block px-4 py-2 bg-brand-green text-white rounded-md hover:bg-green-700 transition" 
                      data-article-id="<?php echo $article['article_id']; ?>"
                      data-author-id="<?php echo $article['author_id']; ?>"
                      data-article-title="<?php echo htmlspecialchars($article['title']); ?>">
                Request Edit Access
              </button>
            </div>
          <?php } elseif ($hasRequested) { ?>
            <div class="mt-4">
              <span class="inline-block px-4 py-2 bg-yellow-100 text-yellow-800 rounded-md text-sm">
                Edit Request Pending
              </span>
            </div>
          <?php } elseif ($hasEditAccess) { ?>
            <div class="mt-4">
              <span class="inline-block px-4 py-2 bg-green-100 text-green-800 rounded-md text-sm">
                You have edit access
              </span>
            </div>
          <?php } ?>
        </article>
      <?php } ?>
    </section>
  </main>

  <!-- Edit Request Modal -->
  <div id="editRequestModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
      <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Request Edit Access</h3>
        <form id="editRequestForm">
          <input type="hidden" id="requestArticleId" name="article_id">
          <input type="hidden" id="requestAuthorId" name="author_id">
          
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Article:</label>
            <p id="requestArticleTitle" class="text-sm text-gray-600 bg-gray-50 p-2 rounded"></p>
          </div>
          
          <div class="mb-4">
            <label for="requestMessage" class="block text-sm font-medium text-gray-700 mb-2">Message (Optional):</label>
            <textarea id="requestMessage" name="message" rows="3" 
                      class="w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue"
                      placeholder="Explain why you'd like to edit this article..."></textarea>
          </div>
          
          <div class="flex gap-3">
            <button type="submit" class="flex-1 px-4 py-2 bg-brand-green text-white rounded-md hover:bg-green-700 transition">
              Send Request
            </button>
            <button type="button" id="cancelRequestBtn" class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
              Cancel
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script>
    $(document).ready(function() {
      // Handle edit request button click
      $('.requestEditBtn').on('click', function() {
        var articleId = $(this).data('article-id');
        var authorId = $(this).data('author-id');
        var articleTitle = $(this).data('article-title');
        
        $('#requestArticleId').val(articleId);
        $('#requestAuthorId').val(authorId);
        $('#requestArticleTitle').text(articleTitle);
        $('#editRequestModal').removeClass('hidden');
      });
      
      // Handle cancel button
      $('#cancelRequestBtn').on('click', function() {
        $('#editRequestModal').addClass('hidden');
      });
      
      // Handle form submission
      $('#editRequestForm').on('submit', function(e) {
        e.preventDefault();
        
        var formData = {
          article_id: $('#requestArticleId').val(),
          author_id: $('#requestAuthorId').val(),
          message: $('#requestMessage').val(),
          requestEditAccess: 1
        };
        
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: formData,
          success: function(response) {
            if (response.trim() === 'success') {
              alert('Edit request sent successfully!');
              location.reload();
            } else {
              alert('Failed to send edit request: ' + response);
            }
          },
          error: function() {
            alert('An error occurred while sending the request.');
          }
        });
      });
    });
  </script>
</body>
</html>
