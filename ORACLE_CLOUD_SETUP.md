# Oracle Cloud Always Free Tier Setup Guide

## Step 1: Create Oracle Cloud Account
1. Go to: https://cloud.oracle.com
2. Sign up for Free Tier account
3. Verify email address
4. Choose region (recommend: us-phoenix-1 or us-ashburn-1 - closest to users)

## Step 2: Activate Always Free Tier
1. After account creation, sign into Console
2. Navigate to "Always Free" banner in main menu
3. Review free tier services:
   - Compute: 4 ARM-based VMs (OAMP7), 24GB RAM each
   - Block Storage: 200GB (2 volumes)
   - Object Storage: 10TB/month
   - Load Balancer: 1
   - Databases: 2 Autonomous Transaction Processing databases

## Step 3: Create ARM VM (Always Free Tier)
1. In Oracle Cloud Console, go to:
   - Compute → Instances → Create Instance
   - Image: "Oracle Linux" → "Latest" (Oracle Linux 8 or 9)
   - Shape: "VM.Standard.A1.Flex" (Always Free): OAMP7
   - OCPUs: 4 (Always Free)
   - Memory: 24 GB memory (Always Free)
   - SSH Key: Create or import SSH key for opc user
   - Networking: Create VCN and subnet

2. Configure Networking:
   - Virtual Cloud Network (VCN): Create new
   - Subnet: Public subnet
   - Internet Gateway: Ensure "Use Internet Gateway" is checked

3. Security Rules:
   - Add Ingress Rules:
     - Type: Ingress
     - Protocol: TCP
     - Source: 0.0.0.0/0
     - Port: 80 (HTTP)
     - Port: 443 (HTTPS)
     - Port: 22 (SSH)
     - Port: 2375, 3375 (Docker)
   - Allow public IP assignment

4. Create Instance

## Step 4 Install Docker on Oracle Cloud VM
SSH into your new Oracle Cloud VM:

```bash
# Update system
sudo dnf update -y

# Install Docker
sudo dnf -y install docker
sudo systemctl start docker
sudo systemctl enable docker
sudo usermod -aG docker opc

# Verify Docker
docker --version
docker run hello-world

# Install Docker Compose
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose
docker-compose --version

# Install additional tools
sudo dnf -y install git wget nginx curl

# Clone Veteranet repository (if available)
# sudo -u opc git clone https://github.com/your-org/veteranet-website.git
```

## Step 5: Create Docker Setup Script
Create `/home/opc/veteranet-setup.sh`:

```bash
#!/bin/bash
# Veteranet Docker Setup Script

echo "=== Setting up Veteranet on Oracle Cloud ==="

# Create directories
mkdir -p ~/veteranet/website
mkdir -p ~/veteranet/gem-finder
mkdir -p ~/veteranet/litellm

# Copy files from current server
# OPTION A: Using SCP from current server
# scp -r /home/opsuser/OpenCode_Projects/veteranet-website/* opc@oracle-vm-ip:~/veteranet/website/
# scp -r /home/opsuser/altcoin-gem-finder/* opc@oracle-vm-ip:~/veteranet/gem-finder/

# OPTION B: Download from GitHub (if repo exists)
# sudo -u opc git clone https://github.com/veteranet/veteranet-website.git ~/veteranet/website

# Set proper permissions
sudo chown -R opc:opc ~/veteranet

# Create Docker Compose file for Veteranet website
cat > ~/veteranet/website/docker-compose.yml <<'EOF'
version: '3.8'

services:
  web:
    image: veteranet-web:latest
    build: .
    container_name: veteranet-web
    ports:
      - "80:80"
    volumes:
      - ./www/html:/var/www/html
    environment:
      - PHP_MEMORY_LIMIT=256M
    restart: unless-stopped
EOF

# Create Docker Compose file for Cloudflare tunnel
cat > ~/veteranet/website/tunnel-compose.yml <<'EOF'
version: '3.8'

services:
  cloudflare-tunnel:
    image: cloudflare/cloudflared:latest
    container_name: cloudflare-tunnel
    restart: unless-stopped
    command: tunnel run --token eyJhIjoiN2MxNTI3ODk2ZjU4OGIzMWM3Zjc1YTIxY2UyYjgwMzYiLCJ0IjoiODVkNDdhMTktMmZlMi00MDk3LWJhNjktNjFhNzc3YjliNmIyIiwicyI6IlpqVm1OemczWkdJdFlXTXlOQzAwTVRsbUxXRmpObVF0WVdGaU9XUTJPR0U1TXpZNSJ9
    # Note: Update hostname config in Cloudflare Zero Trust dashboard to point to Oracle Cloud VM public IP

  gem-finder-tunnel:
    image: cloudflare/cloudflared:latest
    container_name: gem-finder-tunnel
    restart: unless-stopped
    command: tunnel run --token [GEM_FINDER_TOKEN]
    # Note: Create separate tunnel for gemfinder or use existing one
EOF

# Start services
echo "=== Starting Docker services ==="
cd ~/veteranet/website
docker-compose -f docker-compose.yml up -d

echo "=== Services started ==="
echo "Access at: http://$(curl -s ifconfig.me)/"
echo "Test with: curl http://$(curl -s ifconfig.me)/"
```

chmod +x ~/veteranet-setup.sh
~/veteranet-setup.sh
```

## Step 6: Update Cloudflare Tunnel Configuration
In Cloudflare Zero Trust dashboard:
1. Go to Tunnels → veteranet-tunnel
2. Edit "Published application routes"
3. Change hostname service from:
   - Old: `http://10.0.0.112:80`
   - New: `http://ORACLE_VM_PUBLIC_IP:80` (get IP from Oracle Cloud console)

## Step 7: Export Website Files
From your current server (10.0.0.112):

```bash
# Export Docker images
docker save veteranet-web:latest > veteranet-web.tar
docker save cloudflare/cloudflared:latest > cloudflare-tunnel.tar

# Copy files to Oracle Cloud
scp veteranet-web.tar cloudflare-tunnel.tar opc@[ORACLE_VM_IP]:~/
```

On Oracle Cloud VM:
```bash
docker load < veteranet-web.tar
docker load < cloudflare-tunnel.tar
rm veteranet-web.tar cloudflare-tunnel.tar
```

## Step 8: Start Cloudflare Tunnel on Oracle Cloud
On Oracle Cloud VM:

```bash
docker run -d --name cloudflare-tunnel --restart unless-stopped \
  cloudflare/cloudflared:latest \
  tunnel run --token eyJhIjoiN2MxNTI3ODk2ZjU4OGIzMWM3Zjc1YTIxY2UyYjgwMzYiLCJ0IjoiODVkNDdhMTktMmZlMi00MDk3LWJhNjktNjFhNzc3YjliNmIyIiwicyI6IlpqVm1OemczWkdJdFlXTXlOQzAwTVRsbUxXRmpObVF0WVdGaU9XUTJPR0U1TXpZNSJ9
```

## Step 9: Verify Deployment

```bash
# Test web server
curl http://localhost/

# Check container status
docker ps

# Check logs
docker logs cloudflare-tunnel

# Test from external
curl http://$(curl -s ifconfig.me)/
```

## Step 10: Update Cloudflare DNS Routing
In Cloudflare DNS dashboard:
1. Get Oracle Cloud VM public IP (from Oracle console)
2. If needed, update A record (may require CNAME for tunnel routing)
3. Tunnel configuration point to new IP in Cloudflare Zero Trust

## Resource Allocations (Always Free Tier Limits)

**Compute:**
- 1 ARM AMP7 VM (24GB OAMP7, 4 OCPU)
- 3 additional ARM VMs (E2.1.Micro, 1 OCPU, 8GB RAM)
- 2 AMD VMs (E5.Flex, 4 OCPU, 24GB RAM) - limited usage

**Storage:**
- Block Storage: 200GB total (2x100GB volumes)
- Object Storage: 10TB/month

**Network:**
- Load Balancer: 1
- Public IP: 2 static public IPs
- Egress: 10TB/month free

**Database:**
- 2 Autonomous Transaction Processing databases (20GB each)

**Key Notes:**
- 1 ARM VM "Always Free" (OAMP7 with 24GB RAM)
- 3 "Flexible" ARM VMs (8GB each)
- 2 AMD VMs (limited, 3360 hours/month free)
- Need to explicitly choose "Always Free" option during VM creation

## Troubleshooting

### Docker won't start:
```bash
sudo systemctl start docker
sudo systemctl enable docker
```

### Ports not accessible:
Check security rules in Oracle Cloud console:
- Compute → Instances → Instance Details → Cloud Shell
- Network → VCN → Security Lists → Ingress Rules
- Ensure ports 80, 443, 22, 2375 are open to 0.0.0.0/0

### SSH connection issues:
```bash
# From local machine
ssh-keygen -f ~/.ssh/oracle_opensshkey
# Upload public key contents to Oracle Cloud SSH keys during VM creation
ssh -i ~/.ssh/oracle_opensshkey opc@[ORACLE_VM_IP]
```

### Container connectivity:
```bash
# Check if containers can communicate
docker network inspect bridge
docker exec veteranet-web ping -c 1 cloudflare-tunnel

# Bridge network on Oracle Cloud may need manual configuration
docker network create veteranet-net
docker network connect veteranet-net cloudflare-tunnel
docker network connect veteranet-net veteranet-web
```

## Timeline

Setup should take:
1. **15-30 minutes**: Oracle Cloud account creation and VM provisioning
2. **10-15 minutes**: Docker installation
3. **5-10 minutes**: File migration
4. **5-10 minutes**: Cloudflare tunnel reconfiguration
5. **10 minutes**: Testing and verification

**Total: 45-65 minutes** for full migration

## Next Steps After Setup

1. **Test full deployment** from external browser
2. **Monitor resource usage** with `docker stats`
3. **Set up backups** for code and data
4. **Configure monitoring/alerts** for downtime
5. **Document access procedures** for management

Oracle Cloud Always Free Tier provides significant resources at $0/month and is fully suitable for your Veteranet deployment needs.