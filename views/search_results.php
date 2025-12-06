<h2>Kết quả tìm kiếm cho: "<?php echo htmlspecialchars($_GET['keyword']); ?>"</h2>

<?php if (isset($results) && $results && $results->num_rows > 0): ?>
    <div class="product-list">
        <?php while ($row = $results->fetch_assoc()): ?>
            <div class="product-item">
                <img src="images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p class="price">
                    <?php if (is_numeric($row['price'])): ?>
                        <?php echo number_format($row['price'], 0, ',', '.') . ' VNĐ'; ?>
                    <?php else: ?>
                        Giá: <?php echo htmlspecialchars($row['price']); ?>
                    <?php endif; ?>
                </p>
                <button>Xem chi tiết</button>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p>Không tìm thấy sản phẩm nào phù hợp với từ khóa: "<?php echo htmlspecialchars($_GET['keyword']); ?>".</p>
<?php endif; ?>