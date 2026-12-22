<!-- FOOTER -->
    <footer class="site-footer">
      <div class="upper-footer">
        <div class="footer-col">
          <h5>Quick Links</h5>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="games.php">Games</a></li>
            <li><a href="play-together.php">Play Together</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h5>Join Community</h5>
          <div class="subscribe-form">
            <input type="email" placeholder="Email address" />
            <button type="button">ENTER</button>
          </div>
        </div>
      </div>
    </footer>

    <?php if (!empty($pageScript)): ?>
      <script src="<?= htmlspecialchars($pageScript); ?>"></script>
    <?php endif; ?>
  </body>
</html>