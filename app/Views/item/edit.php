<?= $this->extend('item/layout/main') ?>

<?= $this->section('content') ?>


<div class="container"> 
    <h1>Update Item</h1>
        <a class="btn btn-primary" href="<?= base_url('item/index') ?>" role="button">Back</a>
    <div class="row">

    <form action="<?= base_url('item/edit/'.$item->id) ?>" method="POST">

        <?php if(isset($validation)): ?>
            <div class="alert alert-danger" role="alert">
                <?= $validation->listErrors()?>
            </div>
        <?php endif; ?>

        <div class="form-group row">
        <label for="id" class="col-4 col-form-label">ID</label> 
        <div class="col-8">
                <input 
                id="id" 
                name="id" 
                type="text" 
                value="<?= set_value('id', $item->id) ?>"
                class="form-control" >
        </div>
    </div>

    <div class="form-group row">
        <label for="name" class="col-4 col-form-label">Name</label> 
        <div class="col-8">
                <input 
                id="name" 
                name="name" 
                placeholder="Item name" 
                type="text" 
                value="<?= set_value('name', $item->name) ?>"
                class="form-control" >
        </div>
    </div>
    <div class="form-group row">
        <label for="price" class="col-4 col-form-label">Price</label> 
            <div class="col-8">
            <div class="input-group">
            <div class="input-group-prepend">
            <div class="input-group-text">Php</div>
            </div> 
                <input 
                id="price" 
                name="price" 
                type="text" 
                value="<?= set_value('price', $item->price) ?>"
                class="form-control" >
            </div>
        </div>
    </div>
    <div class="form-group row">
        <label for="description" class="col-4 col-form-label">Description</label> 
        <div class="col-8">
            <textarea 
            id="description" 
            name="description" 
            cols="40" rows="5" 
            class="form-control" ><?= set_value('description', $item->description) ?>
            </textarea>
        </div>
    </div> 
            <div class="form-group row">
            <div class="offset-4 col-8">
            <button name="submit" type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </form>
    </div>
</div>
<?= $this->endSection('content') ?>