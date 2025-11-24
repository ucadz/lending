<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interest Settings - Lending System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/fontawesome/all.min.css">
    <link rel="stylesheet" href="assets/sweetalert2/sweetalert2.min.css">
</head>
<body>
    <div class="main-content">
        <div class="content">
            <div class="page-header">
                <h1>Interest Increase Settings</h1>
                <p>Customize how much interest increases when payments become overdue</p>
            </div>

            <div class="form-container">
                <div class="form-card">
                    <div class="form-header">
                        <h2>Flexible Interest Increase</h2>
                    </div>
                    
                    <div style="padding: 20px;">
                        <!-- Current Setting Display -->
                        <div id="currentSetting" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                            <h3><i class="fas fa-cog"></i> Current Setting</h3>
                            <div id="currentMultiplier">Loading...</div>
                        </div>

                        <!-- Quick Options -->
                        <div style="margin-bottom: 20px;">
                            <h3><i class="fas fa-bolt"></i> Quick Options</h3>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
                                <button class="btn btn-secondary" onclick="setMultiplier(1.25)">
                                    <i class="fas fa-plus"></i> 25% Increase<br>
                                    <small>₱500 → ₱625</small>
                                </button>
                                <button class="btn btn-secondary" onclick="setMultiplier(1.5)">
                                    <i class="fas fa-plus"></i> 50% Increase<br>
                                    <small>₱500 → ₱750</small>
                                </button>
                                <button class="btn btn-primary" onclick="setMultiplier(2.0)">
                                    <i class="fas fa-times"></i> 100% Increase (Double)<br>
                                    <small>₱500 → ₱1,000</small>
                                </button>
                                <button class="btn btn-secondary" onclick="setMultiplier(2.5)">
                                    <i class="fas fa-times"></i> 150% Increase<br>
                                    <small>₱500 → ₱1,250</small>
                                </button>
                                <button class="btn btn-secondary" onclick="setMultiplier(3.0)">
                                    <i class="fas fa-times"></i> 200% Increase (Triple)<br>
                                    <small>₱500 → ₱1,500</small>
                                </button>
                            </div>
                        </div>

                        <!-- Custom Input -->
                        <div style="margin-bottom: 20px;">
                            <h3><i class="fas fa-edit"></i> Custom Multiplier</h3>
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <input type="number" id="customMultiplier" step="0.1" min="1.0" max="10.0" value="2.0" style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                                <button class="btn btn-primary" onclick="setCustomMultiplier()">
                                    <i class="fas fa-save"></i> Apply
                                </button>
                            </div>
                            <small style="color: #666;">Enter any value between 1.0 and 10.0</small>
                        </div>

                        <!-- Examples -->
                        <div style="background: #e9ecef; padding: 15px; border-radius: 8px;">
                            <h3><i class="fas fa-lightbulb"></i> Examples</h3>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 10px;">
                                <div><strong>1.25x:</strong> ₱500 → ₱625 (25% increase)</div>
                                <div><strong>1.5x:</strong> ₱500 → ₱750 (50% increase)</div>
                                <div><strong>2.0x:</strong> ₱500 → ₱1,000 (100% increase)</div>
                                <div><strong>2.5x:</strong> ₱500 → ₱1,250 (150% increase)</div>
                                <div><strong>3.0x:</strong> ₱500 → ₱1,500 (200% increase)</div>
                                <div><strong>4.0x:</strong> ₱500 → ₱2,000 (300% increase)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Load current setting
        async function loadCurrentSetting() {
            try {
                const response = await fetch('api/flexible_interest_increase.php');
                const result = await response.json();
                
                if (result.success) {
                    const multiplier = result.current_setting.multiplier;
                    document.getElementById('currentMultiplier').innerHTML = `
                        <strong>Current Multiplier:</strong> ${multiplier}x<br>
                        <strong>Example:</strong> ₱500.00 → ₱${(500 * multiplier).toFixed(2)} (${((multiplier - 1) * 100).toFixed(1)}% increase)
                    `;
                    document.getElementById('customMultiplier').value = multiplier;
                }
            } catch (error) {
                console.error('Error loading current setting:', error);
            }
        }

        // Set multiplier using quick options
        async function setMultiplier(multiplier) {
            await updateMultiplier(multiplier);
        }

        // Set custom multiplier
        async function setCustomMultiplier() {
            const multiplier = parseFloat(document.getElementById('customMultiplier').value);
            if (multiplier >= 1.0 && multiplier <= 10.0) {
                await updateMultiplier(multiplier);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Value',
                    text: 'Please enter a value between 1.0 and 10.0'
                });
            }
        }

        // Update multiplier
        async function updateMultiplier(multiplier) {
            try {
                const response = await fetch('api/change_interest_multiplier.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ multiplier: multiplier })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        html: `Interest increase multiplier updated to <strong>${multiplier}x</strong>!<br><br>Example: ₱500.00 → ₱${(500 * multiplier).toFixed(2)}`
                    });
                    loadCurrentSetting(); // Reload current setting
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.error
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error updating multiplier. Please try again.'
                });
            }
        }

        // Load current setting on page load
        document.addEventListener('DOMContentLoaded', loadCurrentSetting);
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>
