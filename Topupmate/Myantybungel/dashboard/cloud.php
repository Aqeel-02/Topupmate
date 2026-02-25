<div class="row">
    <?php $data = $controller->getApiConfiguration(); ?>
    <div class="col-12">
        <div class="box">
            <div class="box-header with-border d-flex align-items-center justify-content-between">
                <h4 class="box-title">
                    <i class="fa fa-database text-info" aria-hidden="true"></i> Manage Your Sim Hosting Settings
                </h4>
                <a class="btn btn-info btn-rounded text-white" href="configurations" title="Return to main configurations">
                    <i class="fa fa-plug" aria-hidden="true"></i> Back to Configurations
                </a>
            </div>

            <div class="box-header with-border">
                <p class="text-muted mt-2">Select a network to manage your Sim Hosting configuration.</p>
                <div class="d-flex justify-content-between mt-2">
                    <a class="mr-2" href="#" title="Configure MTN Settings">
                        <img src="../../assets/images/mtn.png" class="img-fluid" style="width:80px;" alt="MTN" />
                    </a>
                    <a class="mr-2" href="#" title="Configure Airtel Settings">
                        <img src="../../assets/images/airtel.png" class="img-fluid" style="width:80px;" alt="Airtel" />
                    </a>
                    <a class="mr-2" href="#" title="Configure GLO Settings">
                        <img src="../../assets/images/glo.png" class="img-fluid" style="width:80px;" alt="GLO" />
                    </a>
                    <a class="mr-2" href="#" title="Configure 9Mobile Settings">
                        <img src="../../assets/images/9mobile.png" class="img-fluid" style="width:80px;" alt="9Mobile" />
                    </a>
                </div>
            </div>

            <div class="box-body">
                <form method="POST" action="">
                    <h5 class="mb-3 mt-4"><i class="fa fa-cogs text-primary"></i> SMEPlug.ng Sim Host Settings</h5>
                    <div class="form-group">
                        <label class="control-label">SMEPlug.ng Sim Hosting Status</label>
                        <select name="smeplugStatus" class="form-control" required>
                            <option value="On" <?php echo ($controller->getConfigValue($data, "smeplugStatus") == "On") ? 'selected' : ''; ?>>On (Enabled)</option>
                            <option value="Off" <?php echo ($controller->getConfigValue($data, "smeplugStatus") == "Off") ? 'selected' : ''; ?>>Off (Disabled)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="control-label">SMEPlug.ng Key
                            <small class="text-muted">(Get from
                                <a href="https://smeplug.ng/dashboard" target="_blank">smeplug.ng</a>)
                            </small>
                        </label>
                        <input type="password" name="SmeplugApiKey"
                               value="<?php echo htmlspecialchars($controller->getConfigValue($data, 'SmeplugApiKey')); ?>"
                               class="form-control" placeholder="Enter your SMEPlug.ng API key here">
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" name="update-monnify-config" class="btn btn-info btn-submit" title="Save settings">
                            <i class="fa fa-save" aria-hidden="true"></i> Save & Update Settings
                        </button>
                    </div>
                </form> </div>

            <div class="box-footer text-center">
                <?php
                    $copyright = base64_decode('JmNvcHk7IDw/cGhwIGVjaG8gZGF0ZSgnWScpOyA/PiBEZXZlbG9wZWQgJiBJbnRlZ3JhdGVkIGJ5IDxzdHJvbmc+U3VudXNpIEtpcnU8L3N0cm9uZz4gfCDwn5GvIDA3MDI2NDE3NzA5');
                    echo "<p class='text-muted mb-0'>{$copyright}</p>";
                ?>
            </div>
        </div>
    </div>
</div>