import os
import django
import sys

# Setup Django environment
sys.path.append(os.path.dirname(os.path.abspath(__file__)))
os.environ.setdefault('DJANGO_SETTINGS_MODULE', 'config.settings')
django.setup()

from core.models import Category, Product

def seed():
    # Clear existing data
    Product.objects.all().delete()
    Category.objects.all().delete()

    # Categories
    categories_data = [
        {'name': 'Full Stack Development', 'alias': 'full-stack-development'},
        {'name': 'Design & UI/UX', 'alias': 'design-ui-ux'},
        {'name': 'Mobile App Dev', 'alias': 'mobile-app-dev'},
        {'name': 'Data Science & AI', 'alias': 'data-science-ai'},
        {'name': 'Software Testing', 'alias': 'software-testing'},
    ]

    categories = {}
    for cat_data in categories_data:
        cat, created = Category.objects.get_or_create(
            name=cat_data['name'],
            defaults={'alias': cat_data['alias'], 'status': 1}
        )
        categories[cat_data['name']] = cat

    # Mappings for legacy images
    images_map = {
        'Python Certification Course': 'photo_1526374965328_7f61d4dc18c5_auto_format_fit_c.jpg',
        'MERN Stack Development': 'photo_1633356122544_f134324a6cee_auto_format_fit_c.jpg',
        'UI/UX Design Masterclass': 'photo_1581472723648_909f4851d4ae_auto_format_fit_c.jpg',
        'Graphic Design Pro': 'photo_1547658719_da2b51169166_auto_format_fit_crop.jpg',
        'Android Training': 'photo_1512941937669_90a1b58e7e9c_auto_format_fit_c.jpg',
        'iOS Certification': 'photo_1551650975_87deedd944c3_auto_format_fit_crop.jpg',
        'Data Science & ML': 'photo_1550751827_4bd374c3f58b_auto_format_fit_crop.jpg',
        'AI & Neural Networks': 'photo_1515879218367_8466d910aaa4_auto_format_fit_c.jpg',
        'Automation Testing': 'automation-testing.webp',
        'Manual Testing Course': 'Manual-testing-course.webp',
    }

    # Products with legacy images
    products_data = [
        {
            'name': 'Python Certification Course',
            'category': 'Full Stack Development',
            'description': 'Master Python from basics to advanced levels with real-world projects.',
            'price': 15000,
        },
        {
            'name': 'MERN Stack Development',
            'category': 'Full Stack Development',
            'description': 'Build full-stack web applications using MongoDB, Express, React, and Node.js.',
            'price': 25000,
            'image': 'mern-stack-developer-course.webp'
        },
        {
            'name': 'UI/UX Design Masterclass',
            'category': 'Design & UI/UX',
            'description': 'Learn user research, wireframing, and high-fidelity prototyping with Figma.',
            'price': 18000,
            'image': 'ui-ux-design-course.webp'
        },
        {
            'name': 'Graphic Design Pro',
            'category': 'Design & UI/UX',
            'description': 'Master Adobe Photoshop, Illustrator, and InDesign for professional design.',
            'price': 12000,
            'image': 'graphic-design-course.webp'
        },
        {
            'name': 'Android Training',
            'category': 'Mobile App Dev',
            'description': 'Create powerful native Android apps using Kotlin and Java.',
            'price': 20000,
            'image': 'ait.webp'
        },
        {
            'name': 'iOS Certification',
            'category': 'Mobile App Dev',
            'description': 'Build premium iOS applications using Swift and SwiftUI.',
            'price': 22000,
            'image': 'ios_dev.png'
        },
        {
            'name': 'Data Science & ML',
            'category': 'Data Science & AI',
            'description': 'Analyze large datasets and build predictive models using Machine Learning.',
            'price': 30000,
            'image': 'data_science.png'
        },
        {
            'name': 'AI & Neural Networks',
            'category': 'Data Science & AI',
            'description': 'Deep dive into Deep Learning, CNNs, and RNNs for AI applications.',
            'price': 35000,
            'image': 'data-science-al-ml.webp' # Note: check if this exists, if not use data_science.png
        },
        {
            'name': 'Automation Testing',
            'category': 'Software Testing',
            'description': 'Learn Selenium, Appium, and JMeter for automated quality assurance.',
            'price': 15000,
            'image': 'automation-testing.webp'
        },
        {
            'name': 'Manual Testing Course',
            'category': 'Software Testing',
            'description': 'Fundamental principles of testing, bug reporting, and SDLC/STLC.',
            'price': 8000,
            'image': 'Manual-testing-course.webp'
        },
    ]

    for prod_data in products_data:
        image_filename = images_map.get(prod_data['name'], '')
        Product.objects.create(
            name=prod_data['name'],
            alias=prod_data['name'].lower().replace(' ', '-'),
            category=categories[prod_data['category']],
            description=prod_data['description'],
            price=prod_data['price'],
            sub_image=image_filename,
            status=1
        )

    print("Database seeded successfully with original website images.")

if __name__ == '__main__':
    seed()
