# Portal Sorrimed - Deployment Packager
# This script prepares a ZIP file for manual or script-based upload to hosting.

$ProjectName = "portal-sorrimed-deploy"
$ZipFile = "$PSScriptRoot\$ProjectName.zip"
$BuildDir = "$PSScriptRoot\dist-deploy"

echo "🚀 Starting Deployment Packaging..."

# 1. Build Assets
echo "🔨 Building assets..."
npm run build

# 2. Cleanup old build
if (Test-Path $BuildDir) {
    echo "🧹 Removing old build directory..."
    Remove-Item -Recurse -Force $BuildDir
}

if (Test-Path $ZipFile) {
    echo "🧹 Removing old ZIP file..."
    Remove-Item $ZipFile
}

# 3. Create temporary build directory
echo "📁 Creating temporary build directory..."
New-Item -ItemType Directory -Path $BuildDir

# 4. Copy files (excluding unnecessary ones)
echo "📂 Copying files..."
$ExcludeList = @(".git", ".github", "node_modules", "tests", "storage/framework/cache/*", "storage/framework/sessions/*", "storage/framework/views/*", "storage/logs/*", ".env", "*.zip", "dist-deploy")

Copy-Item -Path ".\*" -Destination $BuildDir -Recurse -Exclude $ExcludeList

# 5. Composer Install in build dir (optional but recommended)
# Note: We do this locally to ensure vendor is ready.
echo "📦 Optimizing vendor folder..."
# Since we already have vendor, we just copy it, but it's better to run it if possible.
# For simplicity, we just copy the existing vendor which should be fine if it's already no-dev.
# If not, the user should run composer install --no-dev before this.

# 6. Create ZIP
echo "🗜️ Creating ZIP file..."
Compress-Archive -Path "$BuildDir\*" -DestinationPath $ZipFile -Force

# 7. Cleanup
echo "🧹 Cleaning up..."
Remove-Item -Recurse -Force $BuildDir

echo "✅ Done! You can now upload $ZipFile to your hosting and unzip it."
echo "💡 After unzipping, use http://your-site.com/deploy-utility.php to run migrations."
