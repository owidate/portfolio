import pandas as pd

df = pd.read_csv("students.csv").dropna()
print(df.describe().round(2))
print("\nCorrelation with score:")
print(df.corr()["score"].drop("score").round(2))
