<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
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
      <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 mb-10">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Submit an Article</h1>
        <div class="grid gap-4">
          <input type="text" name="title" placeholder="Input title here" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" />
          <textarea name="description" placeholder="Submit an article!" class="w-full rounded-md border border-gray-300 px-4 py-2 h-32 focus:outline-none focus:ring-2 focus:ring-brand-blue"></textarea>
          <div class="grid gap-2">
            <label class="text-sm font-medium text-gray-700">Article Image (Optional)</label>
            <input type="file" name="article_image" accept="image/*" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue">
            <p class="text-xs text-gray-500">Supported formats: JPEG, PNG, GIF, WebP. Max size: 5MB</p>
          </div>
          <button type="submit" name="insertArticleBtn" class="inline-block px-5 py-3 bg-brand-orange text-white font-semibold rounded-md hover:bg-orange-600 transition w-full">Submit</button>
        </div>
      </form>

      <h2 class="text-3xl md:text-4xl font-extrabold text-brand-green text-center mb-8">Double click to edit article</h2>
      <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
      <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <?php foreach ($articles as $article) { ?>
          <article class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition articleCard">
            <header class="mb-2">
              <h3 class="text-xl font-bold text-gray-900 mb-1"><?php echo htmlspecialchars($article['title']); ?></h3>
              <p class="text-sm text-gray-600"><?php echo htmlspecialchars($article['username']) ?> · 
                <time datetime="<?php echo htmlspecialchars($article['created_at']); ?>"><?php echo date('F j, Y', strtotime($article['created_at'])); ?></time>
              </p>
              <?php if ($article['is_active'] == 0) { ?>
                <p class="text-red-600 font-semibold">Status: PENDING</p>
              <?php } ?>
              <?php if ($article['is_active'] == 1) { ?>
                <p class="text-green-600 font-semibold">Status: ACTIVE</p>
              <?php } ?>
            </header>
            <?php if (!empty($article['image_path'])) { ?>
              <div class="mb-4">
                <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-full h-48 object-cover rounded-lg">
              </div>
            <?php } ?>
            <p class="text-gray-800 whitespace-pre-line mb-4 text-sm"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>

            <form class="deleteArticleForm mb-3">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <input type="submit" class="deleteArticleBtn inline-block px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition" value="Delete">
            </form>

            <div class="updateArticleForm hidden">
              <h4 class="text-lg font-semibold mb-2">Edit the article</h4>
              <form action="core/handleForms.php" method="POST" class="grid gap-3">
                <input type="text" class="w-full rounded-md border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-blue" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                <textarea name="description" class="w-full rounded-md border border-gray-300 px-4 py-2 h-32 focus:outline-none focus:ring-2 focus:ring-brand-blue"><?php echo htmlspecialchars($article['content']); ?></textarea>
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <input type="submit" class="mt-2 inline-block px-4 py-2 bg-brand-blue text-white font-semibold rounded-md hover:bg-blue-600 transition" name="editArticleBtn" value="Save Changes">
              </form>
            </div>
          </article>
        <?php } ?> 
      </section>
    </main>
    <script>
      $('.articleCard').on('dblclick', function (event) {
        var updateArticleForm = $(this).find('.updateArticleForm');
        updateArticleForm.toggleClass('hidden');
      });

      $('.deleteArticleForm').on('submit', function (event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).find('.article_id').val(),
          deleteArticleBtn: 1
        }
        if (confirm("Are you sure you want to delete this article?")) {
          $.ajax({
            type:"POST",
            url: "core/handleForms.php",
            data:formData,
            success: function (data) {
              if (data) {
                location.reload();
              }
              else{
                alert("Deletion failed");
              }
            }
          })
        }
      })
    </script>
  </body>
</html>