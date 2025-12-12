<div class="form-group">
    <label for="price">Price per Unit (₱) *</label>
    <input type="number" id="price" name="price" class="form-control" 
           value="<?php echo number_format($item['price'], 2); ?>" 
           min="0" step="0.01" required>
</div>