import pandas as pd

df = pd.read_csv("patients.csv").dropna()
print(df.describe().round(2))
print("\nCorrelation with high_risk:")
print(df.corr()["high_risk"].drop("high_risk").round(2))
