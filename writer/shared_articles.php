<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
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
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  </head>
  <body class="bg-gradient-to-b from-blue-50 to-white min-h-screen">
    <?php include 'includes/navbar.php'; ?>
    <main class="container mx-auto px-6 py-10 max-w-4xl">
      <h1 class="text-3xl md:text-4xl font-extrabold text-brand-green text-center mb-8">Shared Articles</h1>
      <p class="text-gray-600 text-center mb-8">Articles you have been granted edit access to</p>
      
      <?php $sharedArticles = $editRequestObj->getSharedArticles($_SESSION['user_id']); ?>
      
      <?php if (empty($sharedArticles)) { ?>
        <div class="text-center py-12">
          <div class="text-gray-400 text-6xl mb-4">📝</div>
          <h3 class="text-xl font-semibold text-gray-600 mb-2">No Shared Articles</h3>
          <p class="text-gray-500">You don't have edit access to any articles yet. Request edit access from article authors to collaborate on their content.</p>
        </div>
      <?php } else { ?>
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <?php foreach ($sharedArticles as $article) { ?>
            <article class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition articleCard">
              <header class="mb-2">
                <h2 class="text-xl font-bold text-gray-900 mb-1"><?php echo htmlspecialchars($article['title']); ?></h2>
                <p class="text-sm text-gray-600">
                  <span class="font-medium">Author:</span> <?php echo htmlspecialchars($article['author_username']); ?> · 
                  <time datetime="<?php echo htmlspecialchars($article['created_at']); ?>"><?php echo date('F j, Y', strtotime($article['created_at'])); ?></time>
                </p>
                <p class="text-xs text-brand-green mt-1">
                  <span class="font-medium">Edit access granted:</span> <?php echo date('F j, Y', strtotime($article['access_granted_at'])); ?>
                </p>
              </header>
              <?php if (!empty($article['image_path'])) { ?>
                <div class="mb-4">
                  <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-full h-48 object-cover rounded-lg">
                </div>
              <?php } ?>
              <p class="text-gray-800 whitespace-pre-line mb-4 text-sm"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>

              <div class="updateArticleForm hidden">
                <h3 class="text-lg font-semibold mb-2">Edit the article</h3>
                <form action="core/handleForms.php" method="POST" class="grid gap-3">
                  <input type="text" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                  <textarea name="description" class="w-full rounded-md border border-gray-300 px-4 py-2 h-32 focus:outline-none focus:ring-2 focus:ring-brand-blue"><?php echo htmlspecialchars($article['content']); ?></textarea>
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <input type="submit" class="mt-2 inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition" name="editSharedArticleBtn" value="Save Changes">
                </form>
              </div>
              
              <button class="inline-block px-4 py-2 bg-brand-blue text-white rounded-md hover:bg-blue-600 transition editArticleBtn" data-article-id="<?php echo $article['article_id']; ?>">
                Edit Article
              </button>
            </article>
          <?php } ?>
        </section>
      <?php } ?>
    </main>
    <script>
      $('.editArticleBtn').on('click', function (event) {
        var updateArticleForm = $(this).siblings('.updateArticleForm');
        updateArticleForm.toggleClass('hidden');
        
        if (updateArticleForm.hasClass('hidden')) {
          $(this).text('Edit Article');
        } else {
          $(this).text('Cancel Edit');
        }
      });
    </script>
  </body>
</html>
