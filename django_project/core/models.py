from django.db import models

class Category(models.Model):
    name = models.CharField(max_length=255)
    alias = models.CharField(max_length=255, unique=True)
    img = models.CharField(max_length=255, blank=True, null=True)
    details = models.TextField(blank=True, null=True)
    m_title = models.CharField(max_length=255, blank=True, null=True)
    m_desc = models.TextField(blank=True, null=True)
    m_keyword = models.TextField(blank=True, null=True)
    status = models.IntegerField(default=1)

    def __str__(self):
        return self.name

class Product(models.Model):
    name = models.CharField(max_length=255)
    alias = models.CharField(max_length=255)
    category = models.ForeignKey(Category, on_delete=models.CASCADE, related_name='products')
    description = models.TextField(blank=True, null=True)
    price = models.DecimalField(max_digits=10, decimal_places=2, default=0.00)
    sub_image = models.CharField(max_length=255, blank=True, null=True)
    create_date = models.DateTimeField(auto_now_add=True)
    status = models.IntegerField(default=1)

    def __str__(self):
        return self.name
class ContactMessage(models.Model):
    name = models.CharField(max_length=255)
    email = models.EmailField()
    message = models.TextField()
    created_at = models.DateTimeField(auto_now_add=True)

    def __str__(self):
        return f"{self.name} - {self.email}"
