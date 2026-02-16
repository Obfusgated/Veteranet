# Oracle Cloud Migration - Quick Start Guide

## Status
✅ Oracle Cloud account: Being created
✅ Migration script: Ready
✅ Docker image: Built and saved (veteranet-web.tar.xz: 990KB)

## When Your OCI Account is Ready

### Step 1: Get Your Oracle Cloud VM Details
After logging in to OCI Console:
1. Go to: Compute → Instances → Create Instance
2. Choose: Always Free ARM-based VM
3. Select: "Oracle Linux 8" or "Oracle Linux 9"
4. Shape: VM.Standard.A1.Flex (Always Free): 4 OCPU, 24GB RAM
5. Configure Networking: Create new VCN + subnet + internet gateway
6. SSH: Generate or import SSH key
7. Get public IP from OCI Console

### Step 2: Run Migration Script
```bash
cd /home/opsuser/oci-migration
./migrate-to-oci.sh
```
When prompted, enter your Oracle Cloud VM public IP.

### Step 3: Complete Oracle Cloud Setup
SSH into your new VM:
```bash
# Set up Docker
sudo dnf update -y
sudo dnf -y install docker docker-compose
sudo systemctl start docker
sudo systemctl enable docker
sudo usermod -aG docker opc
```

Load and start containers:
```bash
# Load container images
docker load < /tmp/veteranet-web.tar
docker load < /tmp/cloudflare-tunnel.tar

# Start services
cd ~/veteranet/website
docker-compose up -d
```

### Step 4: Update Cloudflare Tunnel
In Cloudflare Zero Trust dashboard:
- Edit published application routes
- Change service from `http://10.0.0.112:80`
- To: `http://YOUR_OCI_PUBLIC_IP:80`

### Step 5: Test Deployment
```bash
# Local test
curl http://oci-public-ip/

# Tunnel test
docker logs cloudflare-tunnel

# External test
curl https://veteranet.org
```

## Timeline

- OCI Account Creation: 5-10 minutes
- VM Creation: 10-15 minutes
- Migration: 10-15 minutes
- Service Startup: 10-15 minutes
- Testing: 10 minutes
- Total: 45-65 minutes