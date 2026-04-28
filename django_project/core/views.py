from django.shortcuts import render, get_object_or_404
from .models import Category, Product

def index(request):
    trending_products = Product.objects.filter(status=1)[:8]
    categories = Category.objects.filter(status=1)
    return render(request, 'index.html', {
        'trending_products': trending_products,
        'categories': categories
    })

def about(request):
    return render(request, 'about.html')

from django.contrib import messages
from .forms import ContactForm

def contact(request):
    if request.method == 'POST':
        form = ContactForm(request.POST)
        if form.is_valid():
            form.save()
            messages.success(request, 'Your message has been sent successfully! Our team will contact you soon.')
            form = ContactForm() # Reset form
    else:
        form = ContactForm()
    return render(request, 'contact.html', {'form': form})

def courses(request):
    categories = Category.objects.filter(status=1)
    products = Product.objects.filter(status=1)
    return render(request, 'courses.html', {
        'categories': categories,
        'products': products
    })

def placement(request):
    return render(request, 'placement.html')

def events(request):
    return render(request, 'events.html')

def category_detail(request, alias):
    category_alias = alias.replace('-', ' ')
    category = get_object_or_404(Category, alias__iexact=category_alias, status=1)
    products = Product.objects.filter(category=category)
    
    context = {
        'category': category,
        'products': products,
    }
    return render(request, 'category.html', context)

def course_detail(request, id):
    product = get_object_or_404(Product, id=id, status=1)
    return render(request, 'course_detail.html', {'product': product})
