<?= $this->extend('common/main-layout') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <div class="pagetitle">
      <h1>Add Products</h1>
    </div>
    <section class="section">
      <div class="row">
            <div class="col-md-12">
                    <div class="d-flex justify-content-center">
                        <form action="<?= route_to('products.add') ?>" method="post" enctype="multipart/form-data" class="bg-danger1 p-5" style="background:#ffffff;box-shadow: 5px 5px 5px #f3f3f3;">
                            <?= csrf_field() ?>
                                <div class="row ">
                                    <div class="col-md-12">
                                        <div class="form--14">
                                            <input type="file" class="form-control" name="mainimage" id="mainimage" aria-label="mainimage" required>
                                            <select class="custom-select mt-1 mb-1 form-control" name="category" autocomplete="off" required>
                                                    <option selected="" disabled="">Category <i class="fa fa-caret-down" aria-hidden="true"></i></option>
                                                    <option value="General Products">General Products</option>
                                                    <option value="Diabetic Drugs">Diabetic Drugs</option>
                                                    <option value="Antihypertensive Drugs">Antihypertensive Drugs</option>
                                                    <option value="Cardiac Drugs">Cardiac Drugs</option>
                                                    <option value="Injection">Injection</option>
                                                    <option value="Vitamins">Vitamins</option>
                                            </select>
                                            <input type="text" class="form-control" id="medicinename" placeholder="Medicinename" name="medicinename" required>
                                            <button type="submit" name="submit" class="btn btn-sm btn-success text-white font-weight-bold mt-2">Add Products</button>
                                        </div>
                                    </div>
                                </div>
                        </form>
                    </div>
            </div>
      </div>
    </section>
<?= $this->endSection() ?>
