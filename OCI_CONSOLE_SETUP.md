# Step-by-Step: Create OCI Console ARM VM (Always Free Tier)

## Prerequisites
Your OCI credential for authentication, available in Cloud Shell.

## Step 1: Sign into OCI Console
1. Go to: https://cloud.oracle.com
2. Sign in to your tenant (should see URL shows your tenant compartment ID)
3. Look for your compartment ID (it's in the URL: `...compartment/ocid1.tenancy`)

## Step 2: Create Instance
1. Navigate: Compute → Instances → "Create Instance"
2. Click "Create Instance" blue button
3. Choose your compartment ID

### Basic Configuration
- Name: `veteranet-vm`
- Compartment ID: Your tenant compartment ID

### Shape Selection - Always Free Tier
- Click "Change Shape"
- Choose "Always Free" tab
- Select: `VM.Standard.E4.Flex` or `VM.Standard.A1.Flex` (ARM)
- Configure: 4 OCPUs, 24GB RAM
- Create new VCN: `veteranet-vcn`
- Create subnet: `veteranet-subnet-public`
- Assign Public IP: "Assign Public IP Address"
- Create Internet Gateway: "veteranet-igw"
- Configure DNS Zone
- Create SSH keys or paste public key from `~/.ssh/id_rsa.pub`

### Add Security Rules
Click "Add Security Rules" and add:
- SSH (Port 22): Source CIDR 0.0.0.0/0
- HTTP (Port 80): Source CIDR 0.0.0.0/0
- HTTPS (Port 443): Source CIDR 0.0.0.0/0
- Docker Registry (2375, 3375): Source CIDR 0.0.0.0/0

### Image Selection
- Operating System: Oracle Linux 8 or 9
- Version: Latest available

### Volume
- Boot Volume: 50GB
- SSH Key: Paste public key from `~/.ssh/id_rsa.pub` or generate

## Step 3: Provision & Wait
- Click "Create" at bottom
- Wait 2-5 minutes for provisioning
- Check status: "Provisioning" → "Running"

## Step 4: Get Details
Save these from OCI Console:
- **Public IP Address:** Shown when instance is "Running"
- **Instance ID:** Shown in Instance Details
- **VCN ID / Subnet ID / Internet Gateway ID:** From networking section

## Step 5: SSH Into New VM

Once VM is running:

```bash
# From your local machine
ssh -i ~/.ssh/id_rsa opc@[OCI_VM_PUBLIC_IP]
# Accept key fingerprint on first connect
```

## Step 6: Install Docker

```bash
sudo dnf update -y
sudo dnf -y install docker docker-compose git
sudo systemctl start docker
sudo systemctl enable docker
```

## Step 7: Deploy Veteranet

```bash
cd ~
git clone https://github.com/your-org/veteranet-website.git veteranet-website
cd veteranet-website
docker-compose up -d
curl http://localhost/
```

## Step 8: Update Cloudflare Tunnel

Once migration completes:
1. Go to Cloudflare Zero Trust Dashboard
2. Navigate to Tunnels → veteranet-tunnel → Published application routes
3. Update: Service `http://10.0.0.112:80` → `http://[OCI_VM_PUBLIC_IP]:80`

## Timing Estimate

VM Creation: 10-15 minutes
Docker Installation: 5 minutes
Deployment Migration: 5-10 minutes
Total: 20-30 minutes from start to finish

## Save These for Next Steps

- VM Public IP Address (immediately save once instance is running)
- VCN ID
- Subnet ID  
- Internet Gateway ID
- Instance ID

**Note:** These are needed for Cloudflare tunnel update and DNS routing.