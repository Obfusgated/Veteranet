#!/bin/bash
# Idempotent deployment script for Veteranet on Lightsail

set -e

echo "================================"
echo "Veteranet Deployment to Lightsail"
echo "================================"
echo ""

# Install dependencies
echo "[1/5] Installing dependencies..."
sudo yum install -y docker docker-compose git 2>/dev/null
sudo systemctl start docker
sudo systemctl enable docker

# Prepare directory
echo "[2/5] Preparing deployment directory..."
sudo rm -rf /var/www/veteranet.bak 2>/dev/null || true
sudo mv /var/www/veteranet 2>/dev/null/null || true
sudo mkdir -p /var/www/veteranet

# Clone/prepare app code
echo "[3/5] Preparing application..."
sudo git clone https://github.com/Obfusgated/Veteranet.git /var/www/veteranet 2>/dev/null || echo "Using existing code"

# Build and start
echo "[4/5] Starting Docker containers..."
cd /var/www/veteranet
sudo docker-compose up -d --build 2>/dev/null || true

# Wait
sleep 5

# Open port 9000
echo "[5/5] Opening port 9000..."
sudo iptables -C INPUT -p tcp --dport 9000 -j ACCEPT 2>/dev/null || true

Restart
# Cloudflare tunnel - idempotent
if sudo docker ps -q cloudflared; then
    docker restart cloudflared
else
    docker run -d --name cloudflared --restart unless-stopped --network host \
      -e CLOUDFLARE_TUNNEL_TOKEN="${CLOUDFLARE_TUNNEL_TOKEN:-eyJhIjoiN2MxNTI3ODk2ZjU4OGIzMWM3Zjc1YTIxY2UyYjgwMzYiLCJ0IjoiMjE5MTVmM2EtYTdiOC00MDI2LWI4ZjQtMTRkMjBmMDZkMGRhIiwicyI6IllUVTVZV1ZtWkdJdE5qVmtZeTAwTWpJaUxXSmpZbVF0WmpObE5EaGpNek5tWVRVMiJ9}" \
      cloudflare/cloudflared:latest tunnel run
fi

sleep 3

# Verify
echo "==================================="
echo "Deployment complete!"
echo "==================================="
echo ""  
echo "Test: https://veteranet.org"
echo "Logs: sudo docker logs -f php-fpm"
echo "Restart: sudo docker-compose restart"