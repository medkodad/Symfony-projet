echo "---------------------------------------------"
echo "🧩 Installation de PHP 8.0 et extensions..."
echo "---------------------------------------------"

sudo apt update
sudo apt install -y software-properties-common ca-certificates lsb-release apt-transport-https
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.0 php8.0-cli php8.0-common php8.0-mbstring php8.0-xml php8.0-curl php8.0-intl php8.0-zip php8.0-mysql

echo "✅ PHP 8.0 installé avec succès !"
php -v

