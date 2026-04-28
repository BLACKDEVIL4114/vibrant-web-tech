from django.urls import path
from . import views

urlpatterns = [
    path('', views.index, name='index'),
    path('about/', views.about, name='about'),
    path('contact/', views.contact, name='contact'),
    path('courses/', views.courses, name='courses'),
    path('placement/', views.placement, name='placement'),
    path('events/', views.events, name='events'),
    path('category/<str:alias>/', views.category_detail, name='category_detail'),
    path('course/<int:id>/', views.course_detail, name='course_detail'),
]
