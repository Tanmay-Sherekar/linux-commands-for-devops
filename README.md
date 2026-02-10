# linux-commands-for-devops
List of linux commands

Nice one—Linux is basically the native language of DevOps 😄
Here’s a **solid, practical list of Linux commands every DevOps engineer should know**, grouped by what you actually use them for on the job.

---

## File & Directory Management

```bash
ls        # list files
ls -la    # detailed listing
cd        # change directory
pwd       # current path
cp        # copy files
mv        # move / rename
rm        # delete files
rm -rf    # force delete directories (use carefully ⚠️)
mkdir     # create directory
touch     # create empty file
tree      # directory structure view
```

---

## File Viewing & Editing

```bash
cat       # view file content
less      # scroll through file
more      # basic viewer
head      # first lines of file
tail      # last lines of file
tail -f   # live log monitoring
nano      # simple editor
vi / vim  # advanced editor (very important)
```

---

## Search & Text Processing (SUPER important)

```bash
grep      # search text
grep -i   # case-insensitive
grep -r   # recursive search
find      # find files
awk       # text processing
sed       # stream editor
cut       # extract columns
sort      # sort output
uniq      # remove duplicates
wc        # word/line count
```

Example:

```bash
grep -r "ERROR" /var/log
```

---

## Permissions & Ownership

```bash
chmod     # change permissions
chown     # change owner
chgrp     # change group
umask     # default permissions
```

Example:

```bash
chmod 755 script.sh
chown ubuntu:ubuntu file.txt
```

---

## Process Management

```bash
ps        # process status
top       # real-time processes
htop      # enhanced top (if installed)
kill      # terminate process
kill -9   # force kill
nice      # priority
uptime    # system running time
```

---

## Networking

```bash
ip a      # network interfaces
ip r      # routing
ping      # connectivity check
curl      # API / HTTP requests
wget      # download files
netstat   # ports & connections
ss        # modern netstat
traceroute
```

---

## Disk & Memory

```bash
df -h     # disk usage
du -sh    # directory size
free -m   # memory usage
lsblk     # block devices
mount     # mount disks
umount    # unmount disks
```

---

## Package Management (varies by OS)

### Debian/Ubuntu

```bash
apt update
apt install
apt remove
```

### RedHat/CentOS

```bash
yum install
dnf install
```

---

## Archives & Compression

```bash
tar -cvf   # create archive
tar -xvf   # extract archive
gzip       # compress
gunzip     # decompress
zip / unzip
```

---

## Logs & System Monitoring

```bash
journalctl        # systemd logs
journalctl -u     # service logs
dmesg             # kernel logs
watch             # run command repeatedly
```

---

## Environment & Variables

```bash
env
export
echo $PATH
source file.sh
```

---

## DevOps-Specific Daily Commands

```bash
ssh        # remote login
scp        # copy over SSH
rsync     # sync files
crontab   # scheduled jobs
systemctl # manage services
```

Example:

```bash
systemctl status nginx
```

---

## Bonus: Must-Know Combos

```bash
ps aux | grep nginx
cat log.txt | grep ERROR | wc -l
tail -f /var/log/syslog
```

---

