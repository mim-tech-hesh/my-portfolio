<section class="container my-5">
  <h2 class="fw-bold mb-4">Projects</h2>
  <div class="row g-4">
    <?php
    $projects = [
      ['title' => 'Portfolio Website', 'desc' => 'Personal portfolio built with PHP MVC.', 'img' => 'public/images/project1.jpg'],
      ['title' => 'E-commerce UI', 'desc' => 'Product catalog and cart UI prototype.', 'img' => 'public/images/project2.jpg'],
      ['title' => 'Blog Platform', 'desc' => 'Simple blog with comments.', 'img' => 'public/images/project3.jpg'],
    ];
    foreach ($projects as $p): ?>
      <div class="col-md-4">
        <div class="card project-card h-100">
          <img src="<?= $p['img'] ?>" class="card-img-top" alt="<?= htmlspecialchars($p['title']) ?>">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($p['title']) ?></h5>
            <p class="card-text text-muted"><?= htmlspecialchars($p['desc']) ?></p>
            <a href="#" class="btn btn-outline-primary mt-auto">View Details</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
