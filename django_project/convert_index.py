import re
import os

def convert_to_static(content):
    # Match src="..." or href="..." or url(...) where the path doesn't start with http, /, #, or {%
    # and ends with common asset extensions or is in images/ css/ js/ fonts/
    
    # Patterns for HTML attributes
    patterns = [
        (r'(src=["\'])(?!http|/|#|{)([^"\']+\.(?:png|jpg|jpeg|gif|svg|webp|ico|js|css|pdf|woff|woff2|ttf|eot))(["\'])', r'\1{% static "\2" %}\3'),
        (r'(href=["\'])(?!http|/|#|{)([^"\']+\.(?:png|jpg|jpeg|gif|svg|webp|ico|js|css|pdf|woff|woff2|ttf|eot))(["\'])', r'\1{% static "\2" %}\3'),
        # Handle images/ logo.png etc that might not have extensions in the regex above (though most do)
        (r'(src=["\'])(images/[^"\']+)((["\']))', r'\1{% static "\2" %}\3'),
        (r'(href=["\'])(css/[^"\']+)((["\']))', r'\1{% static "\2" %}\3'),
        (r'(href=["\'])(fonts/[^"\']+)((["\']))', r'\1{% static "\2" %}\3'),
        (r'(src=["\'])(js/[^"\']+)((["\']))', r'\1{% static "\2" %}\3'),
    ]
    
    for pattern, replacement in patterns:
        content = re.sub(pattern, replacement, content)
    
    # Also replace .php with /
    content = re.sub(r'href=["\']([^"\']+)\.php(["\'])', r'href="/\1/"', content)
    # Special case for index.php -> /
    content = content.replace('href="/index/"', 'href="/"')
    
    if '{% load static %}' not in content:
        content = '{% load static %}\n' + content
        
    return content

source_path = r'c:\Users\Himanshu\Downloads\vibrant-tech\vibrant-tech\index.php'
dest_path = r'c:\Users\Himanshu\Downloads\vibrant-tech\django_project\templates\index.html'

with open(source_path, 'r', encoding='utf-8') as f:
    content = f.read()

converted = convert_to_static(content)

with open(dest_path, 'w', encoding='utf-8') as f:
    f.write(converted)

print(f"Converted {source_path} to {dest_path}")
