# Deploy the Çınar preview from the command line

Open cPanel Terminal or connect to the FastComet account over SSH. Use the existing cPanel Git checkout if it is already at `~/repositories/cinar`. Otherwise create it once.

```bash
mkdir -p ~/repositories
git clone https://github.com/7mus7y-dotcom/cinar.git ~/repositories/cinar
```

After a pull request is merged to main, run these commands on FastComet.

```bash
cd ~/repositories/cinar
git switch main
git pull --ff-only origin main
bash scripts/deploy-preview.sh
```

The script copies the theme into the WordPress installation for `cinar-preview.peraproperty.com` and reports the deployed commit. Activate Çınar Yeşilköy once from the preview WordPress dashboard. The copy does not delete files from the destination. If an older theme asset needs removal, review it in the preview directory first.

Open https://cinar-preview.peraproperty.com/ after deploying.
