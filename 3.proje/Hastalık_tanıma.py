import tensorflow as tf
from tensorflow.keras.preprocessing.image import ImageDataGenerator
from tensorflow.keras.layers import GlobalAveragePooling2D, Dense, Multiply, Reshape, Concatenate, LayerNormalization, Dropout
from tensorflow.keras.models import Model
from tensorflow.keras.applications import MobileNetV2
from tensorflow.keras.optimizers import Adam
import matplotlib.pyplot as plt
import numpy as np
import seaborn as sns
from sklearn.metrics import confusion_matrix, classification_report
from tensorflow.keras.callbacks import EarlyStopping
from collections import Counter
import os
from PIL import Image, ImageFile
ImageFile.LOAD_TRUNCATED_IMAGES = True
IMAGE_SIZE = (224, 224)
BATCH_SIZE = 32
EPOCHS = 10
LR = 1e-4
NUM_CLASSES = 38
train_dir = "data/train"
valid_dir = "data/valid"
train_gen = ImageDataGenerator(
    rescale=1./255,
    rotation_range=40,
    zoom_range=0.3,
    width_shift_range=0.3,
    height_shift_range=0.3,
    shear_range=0.25,
    brightness_range=[0.5,1.5],
    channel_shift_range=30.0,
    horizontal_flip=True,
    fill_mode="nearest"
).flow_from_directory(
    train_dir,  
    target_size=IMAGE_SIZE,
    batch_size=BATCH_SIZE,
    class_mode="categorical"
)
valid_gen = ImageDataGenerator(rescale=1./255).flow_from_directory(
    valid_dir,
    target_size=IMAGE_SIZE,
    batch_size=BATCH_SIZE,
    class_mode="categorical"
)
counter = Counter(train_gen.classes)
max_val = float(max(counter.values()))
class_weights = {cls: max_val/num_imgs for cls, num_imgs in counter.items()}
def simple_attention_block(inputs):
    x = GlobalAveragePooling2D()(inputs)
    x = Dense(inputs.shape[-1] // 8, activation='relu')(x)
    x = Dense(inputs.shape[-1], activation='sigmoid')(x)
    x = Reshape((1, 1, inputs.shape[-1]))(x)  
    return Multiply()([inputs, x])
mobilenet = MobileNetV2(input_shape=IMAGE_SIZE + (3,), include_top=False, weights='imagenet')
mobilenet.trainable = True
fine_tune_at = 100 
for layer in mobilenet.layers[:fine_tune_at]:
    layer.trainable = False
mobilenet_output = GlobalAveragePooling2D()(mobilenet.output)
esa_features = simple_attention_block(mobilenet.output)
esa_out = GlobalAveragePooling2D()(esa_features)
combined = Concatenate()([mobilenet_output, esa_out])
x = Dense(256, activation='relu')(combined)
x = LayerNormalization()(x)
x = Dropout(0.5)(x)
x = Dense(128, activation='relu')(x)
x = LayerNormalization()(x)
x = Dropout(0.3)(x)
output = Dense(NUM_CLASSES, activation='softmax')(x)

model = Model(inputs=mobilenet.input, outputs=output)
model.compile(optimizer=Adam(learning_rate=LR), 
              loss='categorical_crossentropy', 
              metrics=['accuracy'])
early_stop = EarlyStopping(monitor="val_loss", patience=5, restore_best_weights=True)
history = model.fit(
    train_gen, 
    validation_data=valid_gen, 
    epochs=EPOCHS,
    class_weight=class_weights,
    callbacks=[early_stop]
)
model.save("hastalik_tanima2_best.keras")
y_true = valid_gen.classes
y_pred = model.predict(valid_gen)
y_pred_classes = np.argmax(y_pred, axis=1)
cm = confusion_matrix(y_true, y_pred_classes)
plt.figure(figsize=(15,10))
sns.heatmap(cm, annot=False, cmap="Blues")
plt.title("Confusion Matrix")
plt.show()
print(classification_report(y_true, y_pred_classes, target_names=list(valid_gen.class_indices.keys())))
run_model = tf.function(lambda x: model(x))
concrete_func = run_model.get_concrete_function(
    tf.TensorSpec([1, 224, 224, 3], model.inputs[0].dtype))
converter = tf.lite.TFLiteConverter.from_concrete_functions([concrete_func])
converter.optimizations = [tf.lite.Optimize.DEFAULT]
tflite_model = converter.convert()
with open("hastalik_tanima2_model.tflite", "wb") as f:
    f.write(tflite_model)
print("TFLite dönüşüm başarılı.")
