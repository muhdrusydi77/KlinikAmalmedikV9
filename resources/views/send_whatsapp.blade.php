<form action="/send-bulk-whatsapp" method="POST">
    @csrf
    <label for="numbers">Phone Numbers (comma separated):</label>
    <input type="text" id="numbers" name="numbers" required><br>

    <label for="message">Message:</label>
    <textarea id="message" name="message" required></textarea><br>

    <button type="submit">Send Bulk WhatsApp</button>
</form>
