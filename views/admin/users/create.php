<div class="mt-3 d-flex justify-content-between">
  <h1><?=$title?></h1>
</div>
<div class="container">
    <div class="row g-5">
      <div class="col">
        <form class="needs-validation" novalidate method="POST" action="/admin/users/store" enctype="multipart/form-data">
          <div class="row mb-3">
            <div class="col-sm-6">
              <label for="username" class="form-label">user name</label>
              <div class="input-group has-validation">
                <input type="text" class="form-control" id="username" name="name" placeholder="user name" required>
              <div class="invalid-feedback">
                  user name is required.
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <label for="email" class="form-label">User Email:</label>
              <div class="input-group has-validation">
                <input type="email" class="form-control" id="email" name="email" placeholder="User email" required>
                <div class="invalid-feedback">
                  Valid email is required.
                </div>
              </div>
            </div>

            <div class="col-sm-6">
              <label for="password" class="form-label">User Password</label>
              <div class="input-group has-validation">
                <input type="password" class="form-control" id="password" name="password" placeholder="user password" required>
              <div class="invalid-feedback">
                  User password is required.
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <label for="role" class="form-label">Role</label>
              <select class="form-select" id="role" required name="role_id">
                <option value="">Choose...</option>
                <?php foreach($roles as $role):?>
                <option value="<?=$role->id?>"><?=$role->name?></option>
                <?php endforeach?>
              </select>
              <div class="invalid-feedback">
                Please select a valid role.
              </div>
          </div>

          </div>

          <h4 class="mb-3">Status</h4>
          <div class="form-check mb-3">
            <input type="checkbox" name="status" class="form-check-input" id="status">
            <label class="form-check-label" for="status">(Check if active)</label>
          </div>

          <button class="btn btn-primary btn-lg" type="submit">Create</button>
        </form>
      </div>
    </div>
 
</div>