<div class="container">

  <h1 class="h2"><?=$title?></h1>
    <div class="row g-5">
      <div class="col">
        <form class="needs-validation" novalidate method="POST" action="/admin/roles/store" enctype="multipart/form-data">
          <div class="row g-3">
            <div class="mb-3">
              <label for="rolename" class="form-label">Role name</label>
              <div class="input-group has-validation">
                <input type="text" class="form-control" id="rolename" name="name" placeholder="role name" required>
                <div class="invalid-feedback">
                  role name is required.
                </div>
              </div>
            </div>
          </div>
          
          <button class="btn btn-primary btn-lg" type="submit">Create</button>
        </form>
      </div>
    </div>

</div>