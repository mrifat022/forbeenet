#!/usr/bin/env python3
"""
Mikrotik Connection Monitor
Monitor koneksi ke Mikrotik secara realtime setiap 5 detik
"""

import socket
import time
import subprocess
import platform
from datetime import datetime
from colorama import init, Fore, Back, Style

# Initialize colorama for colored terminal output
init(autoreset=True)

# Konfigurasi Mikrotik (sesuaikan dengan data Anda)
MIKROTIK_CONFIGS = [
    {
        'name': 'Mikrotik Server 1',
        'host': '41.216.186.50',  # Ganti dengan IP Mikrotik Anda
        'port': 8728,
    },
    # Tambahkan server lain jika ada
]

def clear_screen():
    """Clear terminal screen"""
    subprocess.call('cls' if platform.system() == 'Windows' else 'clear', shell=True)

def test_ping(host, timeout=1):
    """Test ping ke host"""
    param = '-n' if platform.system().lower() == 'windows' else '-c'
    command = ['ping', param, '1', '-w' if platform.system().lower() == 'windows' else '-W', str(timeout * 1000 if platform.system().lower() == 'windows' else timeout), host]
    
    try:
        output = subprocess.run(command, stdout=subprocess.PIPE, stderr=subprocess.PIPE, timeout=timeout + 1)
        return output.returncode == 0
    except subprocess.TimeoutExpired:
        return False
    except Exception:
        return False

def test_port(host, port, timeout=5):
    """Test koneksi ke port"""
    start_time = time.time()
    try:
        sock = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
        sock.settimeout(timeout)
        result = sock.connect_ex((host, port))
        sock.close()
        response_time = (time.time() - start_time) * 1000
        
        return {
            'success': result == 0,
            'response_time': round(response_time, 2)
        }
    except socket.error:
        return {
            'success': False,
            'response_time': timeout * 1000
        }

def print_header():
    """Print header"""
    print(Fore.CYAN + Style.BRIGHT + "=" * 80)
    print(Fore.CYAN + Style.BRIGHT + "🔧 MIKROTIK CONNECTION MONITOR - REALTIME")
    print(Fore.CYAN + Style.BRIGHT + "=" * 80)
    print()

def print_server_status(config, ping_ok, port_ok, response_time):
    """Print status server"""
    status = Fore.GREEN + "✅ ONLINE" if (ping_ok and port_ok) else Fore.RED + "❌ OFFLINE"
    
    print(Fore.YELLOW + Style.BRIGHT + f"📡 {config['name']}")
    print(f"   Host: {Fore.CYAN}{config['host']}:{config['port']}")
    print(f"   Status: {status}")
    
    # Ping status
    ping_status = Fore.GREEN + "✓ Reachable" if ping_ok else Fore.RED + "✗ Unreachable"
    print(f"   Ping: {ping_status}")
    
    # Port status
    port_status = Fore.GREEN + f"✓ Open ({response_time} ms)" if port_ok else Fore.RED + "✗ Closed/Filtered"
    print(f"   Port {config['port']}: {port_status}")
    
    # Diagnosis
    if not ping_ok:
        print(Fore.RED + "   ⚠️  Network layer problem - Mikrotik tidak dapat dijangkau")
        print(Fore.YELLOW + "   💡 Cek: Mikrotik nyala? Kabel tersambung? IP benar?")
    elif not port_ok:
        print(Fore.RED + "   ⚠️  Transport layer problem - Port tidak terbuka")
        print(Fore.YELLOW + "   💡 Cek: API service aktif? Firewall allow port?")
    else:
        print(Fore.GREEN + "   ✅ Connection OK - Mikrotik siap digunakan!")
    
    print()

def monitor_loop():
    """Main monitoring loop"""
    iteration = 0
    
    try:
        while True:
            iteration += 1
            clear_screen()
            print_header()
            print(f"🕐 {datetime.now().strftime('%Y-%m-%d %H:%M:%S')} | Iteration #{iteration}")
            print(Fore.WHITE + "Press Ctrl+C to stop monitoring\n")
            
            for config in MIKROTIK_CONFIGS:
                # Test ping
                ping_ok = test_ping(config['host'])
                
                # Test port
                port_result = test_port(config['host'], config['port'])
                
                # Print status
                print_server_status(
                    config,
                    ping_ok,
                    port_result['success'],
                    port_result['response_time']
                )
            
            print(Fore.CYAN + "=" * 80)
            print(Fore.WHITE + "⏳ Next check in 5 seconds...")
            
            # Wait 5 seconds
            time.sleep(5)
            
    except KeyboardInterrupt:
        print("\n")
        print(Fore.YELLOW + "👋 Monitoring stopped by user")
        print(Fore.GREEN + "Thank you for using Mikrotik Connection Monitor!")

if __name__ == "__main__":
    print(Fore.GREEN + Style.BRIGHT + "🚀 Starting Mikrotik Connection Monitor...")
    print(Fore.WHITE + "Initializing...")
    time.sleep(1)
    
    monitor_loop()
