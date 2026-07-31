# Portal Sorrimed - Automated Deployment Script
# This script builds, zips, and uploads the project to your hosting via FTP.

$ProjectName = "portal-sorrimed-deploy"
$ZipFile = "$PSScriptRoot\$ProjectName.zip"
$BuildDir = "$PSScriptRoot\dist-deploy"

# --- FTP CONFIGURATION (Replace with your details) ---
$FtpHost = "ftp.seuhost.com"
$FtpUser = "usuario"
$FtpPass = "senha"
$FtpRemotePath = "/" # Geralmente "/" ou "/public_html/"
# -----------------------------------------------------

echo "🚀 Starting Deployment..."

# 1. Build Assets
echo "🔨 Building assets..."
npm run build

# 2. Cleanup old build
if (Test-Path $BuildDir) { Remove-Item -Recurse -Force $BuildDir }
if (Test-Path $ZipFile) { Remove-Item $ZipFile }

# 3. Create temporary build directory and copy files
echo "📁 Preparing files..."
New-Item -ItemType Directory -Path $BuildDir
$ExcludeList = @(".git", ".github", "node_modules", "tests", "storage/framework/cache/*", "storage/framework/sessions/*", "storage/framework/views/*", "storage/logs/*", ".env", "*.zip", "dist-deploy", "*.ps1")
Copy-Item -Path ".\*" -Destination $BuildDir -Recurse -Exclude $ExcludeList

# 4. Create ZIP
echo "🗜️ Creating ZIP file..."
Compress-Archive -Path "$BuildDir\*" -DestinationPath $ZipFile -Force
Remove-Item -Recurse -Force $BuildDir

# 5. Upload via FTP
echo "📤 Uploading to FTP..."
$RemoteFileUrl = "ftp://$FtpHost$FtpRemotePath$ProjectName.zip"
curl.exe -T "$ZipFile" "$RemoteFileUrl" --user "$($FtpUser):$($FtpPass)"

if ($LASTEXITCODE -eq 0) {
    echo "✅ Upload completed successfully!"
    echo "🌐 Now go to: http://seu-dominio.com/deploy-utility.php?pw=mudar_esta_senha_123"
    echo "👉 Use the 'unzip' command first, then 'migrate'."
} else {
    echo "❌ Upload failed. Please check your FTP credentials."
}
