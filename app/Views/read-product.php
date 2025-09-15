<?= $this->extend('common/main-layout') ?>

<?= $this->section('title') ?>
Display Details
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="pagetitle">
    <h1>View Products</h1>
</div>

<div class="container">
    <div class="row" style="background: #fff;">
        <div class="row" id="box-shadow1">
            <div class="col-md-4" style="border: 1px solid #f6f9ff;background:#fff;">
                <div class="d-flex justify-content-center">
                    <img src="<?= base_url($product['image']) ?>" class="img-fluid">
                </div>
            </div>
            <div class="col-md-5 mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <h5 style="color:#000;">Category : <?= esc($product['category']) ?></h5>
                        <h5 style="color:#000;">Medicinename : <?= esc($product['product_name']) ?></h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mt-5 p-4">
                <span>
                    <a href="<?= route_to('product.delete', $product['id']) ?>" onclick="return confirm('Are you sure you want to delete this Place?');" class="bg-danger text-white btn"><i class="bi bi-trash3" aria-hidden="true"></i></a>
                    <button type="button" class="btn btn-warning text-white" data-bs-toggle="modal" data-bs-target="#edit-<?= $product['id'] ?>" fdprocessedid="qddcvm"><span class="glyphicon glyphicon-edit text-white"></span><i class="bi bi-pencil-square" aria-hidden="true"></i></button>
                </span>
                <div class="modal fade" id="edit-<?= $product['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" enctype="multipart/form-data" action="<?= route_to('product.update', $product['id']) ?>">
                                <?= csrf_field() ?>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <h3>Current Photo</h3>
                                        <img src="<?= base_url($product['image']) ?>" height="120" width="150">
                                        <input type="hidden" name="previous" value="<?= $product['image'] ?>">

                                        <h3>New Photo</h3>
                                        <input type="file" class="form-control" name="mainimage">
                                    </div>

                                    <div class="form-group mt-3">
                                        <label>Category</label>
                                        <input type="text" class="form-control" value="<?= esc($product['category']) ?>" name="category" required>
                                    </div>

                                    <div class="form-group mt-3">
                                        <label>Medicine</label>
                                        <input type="text" class="form-control" value="<?= esc($product['product_name']) ?>" name="medicinename" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <button class="btn btn-warning" name="edit">Update</button>
                                </div>
                            </form>

                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>