</div><!-- end admin-content -->
</div><!-- end admin-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Confirm before delete
var delLinks = document.querySelectorAll('.confirm-delete');
for (var i = 0; i < delLinks.length; i++) {
    delLinks[i].addEventListener('click', function(e) {
        if (!confirm('Are you sure you want to delete this?')) {
            e.preventDefault();
        }
    });
}
</script>
</body>
</html>
