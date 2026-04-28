import os
import re

templates_dir = r'c:\Users\Himanshu\Downloads\vibrant-tech\django_project\templates'

replacements = {
    r'href="index\.php"': 'href="{% url \'index\' %}"',
    r'href="about\.php"': 'href="{% url \'about\' %}"',
    r'href="contact\.php"': 'href="{% url \'contact\' %}"',
    r'href="courses\.php"': 'href="{% url \'courses\' %}"',
    r'href="placement\.php"': 'href="{% url \'placement\' %}"',
    r'href="events\.php"': 'href="{% url \'events\' %}"',
    # Also handle some that might be /about/ already from my previous script but without url tags
    r'href="/about/"': 'href="{% url \'about\' %}"',
    r'href="/contact/"': 'href="{% url \'contact\' %}"',
    r'href="/courses/"': 'href="{% url \'courses\' %}"',
    r'href="/placement/"': 'href="{% url \'placement\' %}"',
    r'href="/events/"': 'href="{% url \'events\' %}"',
}

for root, dirs, files in os.walk(templates_dir):
    for file in files:
        if file.endswith('.html'):
            path = os.path.join(root, file)
            with open(path, 'r', encoding='utf-8') as f:
                content = f.read()
            
            new_content = content
            for pattern, subst in replacements.items():
                new_content = re.sub(pattern, subst, new_content)
            
            if new_content != content:
                with open(path, 'w', encoding='utf-8') as f:
                    f.write(new_content)
                print(f"Updated links in {path}")
