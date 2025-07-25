<div class="mt-3 d-flex justify-content-between">
  <h1><?=$title?></h1>
</div>

<form method="POST" action="/admin/categories/update" enctype="multipart/form-data">
<input type="hidden" name="id" class="form-control" value="<?=$category->id?>">
<div class="mb-3">
  <label for="name" class="form-label">Category name</label>
  <input type="text"  name="name" class="form-control" id="name" value="<?=$category->name?>">
</div>

<div class="mb-3">
  <label for="section_id" class="form-label">Category section</label>
  <select name="section_id" class="form-select" id="section_id">
    <option value="">Choose...</option>

    <?php foreach ($sections as $section):?>
      <option value="<?=$section->id?>" selected=<?php $section->id == $category->section_id ? "selected" : ""?>><?=$section->name?></option>
    <?php endforeach ?>

  </select> 

</div>

<div class="mb-3 input-group">

  <img src="<?=$category->cover?>">
  <input type="hidden" name="_cover" value="<?=$category->cover?>">
  <label class="form-label">Choose file to upload</label>
  <input type="file" accept="image/*" class="form-control" name='cover' capture="Choose file to upload">  
</div>

<div class="mb-3">
<button type="submit" class="btn btn-primary">Update category</button>
</div>
</form>
