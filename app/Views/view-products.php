<?= $this->extend('common/main-layout') ?>

<?= $this->section('title') ?>
View Products
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="pagetitle">
    <h1>View Products</h1>
</div>


<div class="container">
    <div class="row">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-3 mb-4" id="box-shadow1">
                    <a href="<?= route_to('product.read', $product['id']) ?>" style="text-decoration:none; color:inherit;">
                        <div class="card h-100">
                            <div class="d-flex justify-content-center mt-2">
                                <h5><?= esc($product['category']) ?></h5>
                            </div>
                            <div class="d-flex justify-content-center">
                                <img src="<?= base_url($product['image']) ?>"
                                    alt="<?= esc($product['product_name']) ?>"
                                    class="img-fluid" style="max-height:150px;">
                            </div>
                            <div class="d-flex justify-content-center">
                                <h5 style="color:#000;font-weight:600;">
                                    <?= esc($product['product_name']) ?>
                                </h5>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>