<!-- Settings Modal -->
<div class="modal fade" id="settingsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-sliders-h me-2"></i>Dashboard Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Refresh Interval</label>
                    <select class="form-select" id="refreshInterval">
                        <option value="0">Manual</option>
                        <option value="30000">30 seconds</option>
                        <option value="60000" selected>1 minute</option>
                        <option value="300000">5 minutes</option>
                        <option value="900000">15 minutes</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Default View</label>
                    <select class="form-select" id="defaultView">
                        <option value="cards" selected>Cards View</option>
                        <option value="table">Table View</option>
                        <option value="compact">Compact View</option>
                    </select>
                </div>
                <!-- ... other settings ... -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveSettings">Save Settings</button>
            </div>
        </div>
    </div>
</div>

<!-- Theme Modal -->
<div class="modal fade" id="themeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-palette me-2"></i>Theme Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-4">
                    <label class="form-label mb-3">Primary Color</label>
                    <div class="color-options d-flex gap-2">
                        <div class="color-option active" data-color="primary" style="background-color: #4e73df;"></div>
                        <div class="color-option" data-color="purple" style="background-color: #6f42c1;"></div>
                        <div class="color-option" data-color="teal" style="background-color: #20c9a6;"></div>
                        <div class="color-option" data-color="orange" style="background-color: #fd7e14;"></div>
                        <div class="color-option" data-color="red" style="background-color: #e74a3b;"></div>
                    </div>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="sidebarIconsToggle" checked>
                    <label class="form-check-label" for="sidebarIconsToggle">Show Sidebar Icons</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="applyTheme">Apply Theme</button>
            </div>
        </div>
    </div>
</div>

<!-- Reports Modal -->
<div class="modal fade" id="reportsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-chart-line me-2"></i>Analytics & Reports</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Content handled by JS or simple placeholder -->
                <p>Advanced Analytics coming soon...</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>