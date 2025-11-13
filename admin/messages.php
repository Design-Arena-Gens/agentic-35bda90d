<?php
$page_title = 'Contact Messages';
require_once '../config/database.php';
require_once 'header.php';

$conn = db_connect();

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id = intval($_POST['id']);
    $sql = "DELETE FROM contact_messages WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = 'Message deleted successfully!';
        $_SESSION['message_type'] = 'success';
    }

    header('Location: /admin/messages.php');
    exit;
}

// Get all messages
$messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<h2 class="mb-4">Contact Messages</h2>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show">
        <?php
        echo $_SESSION['message'];
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($message = mysqli_fetch_assoc($messages)): ?>
                        <tr>
                            <td><?php echo $message['id']; ?></td>
                            <td><?php echo htmlspecialchars($message['name']); ?></td>
                            <td>
                                <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>">
                                    <?php echo htmlspecialchars($message['email']); ?>
                                </a>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="showMessage(<?php echo htmlspecialchars(json_encode($message)); ?>)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                            </td>
                            <td><?php echo date('M j, Y g:i A', strtotime($message['created_at'])); ?></td>
                            <td>
                                <form method="POST" action="/admin/messages.php" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $message['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Message Modal -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Message Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Name:</strong> <span id="msg_name"></span></p>
                <p><strong>Email:</strong> <a href="#" id="msg_email_link"><span id="msg_email"></span></a></p>
                <p><strong>Date:</strong> <span id="msg_date"></span></p>
                <hr>
                <p><strong>Message:</strong></p>
                <p id="msg_content" class="p-3 bg-light rounded"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function showMessage(message) {
    document.getElementById('msg_name').textContent = message.name;
    document.getElementById('msg_email').textContent = message.email;
    document.getElementById('msg_email_link').href = 'mailto:' + message.email;
    document.getElementById('msg_date').textContent = new Date(message.created_at).toLocaleString();
    document.getElementById('msg_content').textContent = message.message;

    var modal = new bootstrap.Modal(document.getElementById('messageModal'));
    modal.show();
}
</script>

<?php
db_close($conn);
require_once 'footer.php';
?>
