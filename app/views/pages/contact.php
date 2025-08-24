<section class="container my-5">
  <h2 class="fw-bold mb-3">Contact</h2>
  <p class="text-muted">Feel free to reach out for collaborations or just a friendly hello 👋</p>
  <div class="row g-4">
    <div class="col-lg-7">
      <form id="contactForm" novalidate>
        <div class="mb-3">
          <label class="form-label">Your Name</label>
          <input type="text" class="form-control" id="name" required>
          <div class="invalid-feedback">Please enter your name.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" id="email" required>
          <div class="invalid-feedback">Please enter a valid email.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea class="form-control" id="message" rows="4" required></textarea>
          <div class="invalid-feedback">Please write a message.</div>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
        <div id="formResult" class="mt-3"></div>
      </form>
    </div>
    <div class="col-lg-5">
      <div class="card p-3">
        <h6 class="mb-1">Email</h6>
        <p class="text-muted mb-2"><i class="fa-regular fa-envelope me-2"></i> you@example.com</p>
        <h6 class="mb-1">Location</h6>
        <p class="text-muted"><i class="fa-solid fa-location-dot me-2"></i> Dhaka, Bangladesh</p>
      </div>
    </div>
  </div>
</section>
