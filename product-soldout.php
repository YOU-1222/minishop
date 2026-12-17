<?php if ($canBuy): ?>
    <form action="cart_add.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
        <label>個数 <input type="number" name="quantity" value="1" min="1" max="99"></label>
        <button type="submit">カートに入れる</button>
    </form>
<?php else: ?>
    <p>売り切れです。</p>
<?php endif; ?>
